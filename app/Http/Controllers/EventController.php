<?php

namespace App\Http\Controllers;

use App\Models\Configuracione;
use App\Models\Doctor;
use App\Models\Event;
use App\Models\Horario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\PDF;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validamos (cambios mínimos: agrego doctor_id y dejo tus reglas)
        $request->validate([
            'doctor_id'     => 'required|exists:doctors,id',
            'fecha_reserva' => 'required|date',
            'hora_reserva'  => 'required|date_format:H:i',
        ]);

        $doctor = Doctor::find($request->doctor_id);
        $fecha_reserva = $request->fecha_reserva;
        $hora_reserva  = $request->hora_reserva;

        // CORRECCIÓN: obtener el día en texto (Monday, Tuesday, ...) con 'l' (ele), no '1' (uno)
        $dia = date('l', strtotime($fecha_reserva));
        $dia_de_reserva = $this->traducir_dia($dia);

        // Valida si existe el horario del doctor
        $horarios = Horario::where('doctor_id', $doctor->id)
            ->where('dia', $dia_de_reserva)
            ->where('hora_inicio', '<=', $hora_reserva)
            ->where('hora_fin', '>=', $hora_reserva)
            ->exists();

        if (!$horarios) {
            return redirect()->back()->with([
                'mensaje' => 'El doctor no esta disponible en ese horario.',
                'icono' => 'error',
                'hora_reserva'=> 'El doctor no esta disponible en ese horario.',
            ]);
        }

        $fecha_hora_reserva = $fecha_reserva . " " . $hora_reserva;

        //-- Valida si existen eventos duplicados (se conserva tu lógica original)
        $eventos_duplicados = Event::where('doctor_id', $doctor->id)
            ->where('start', $fecha_hora_reserva)
            ->exists();

        if($eventos_duplicados){//--si existe coincidencia con esta validacion
            return redirect()->back()->with([
                'mensaje' => 'Ya existe una reserva con el mismo doctor en esa fecha y hora.',
                'icono' => 'error',
                'hora_reserva'=> 'Ya existe una reserva con el mismo doctor en esa fecha y hora.',
            ]);
        }


        $evento = new Event();
        $evento->title = $request->hora_reserva." ".$doctor->especialidad;
        $evento->start = $request->fecha_reserva." ".$hora_reserva;
        $evento->end = $request->fecha_reserva." ".$hora_reserva;
        $evento->color = '#e82216';
        $evento->user_id = Auth::user()->id;
        $evento->doctor_id  = $request->doctor_id;
        $evento->consultorio_id   = '1';
        $evento->save();


        return redirect()->route('admin.index')
            ->with('mensaje', 'Se registró la reserva de la cita médica de manera correcta')
            ->with('icono', 'success');
    }

    private function traducir_dia($dia)
    {
        $dias = [
            'Monday'    => 'LUNES',
            'Tuesday'   => 'MARTES',
            'Wednesday' => 'MIERCOLES',
            'Thursday'  => 'JUEVES',
            'Friday'    => 'VIERNES',
            'Saturday'  => 'SABADO',
            'Sunday'    => 'DOMINGO',
        ];

        // CORRECCIÓN: si no existe la clave, devolver el mismo texto en mayúsculas (no el arreglo completo)
        return isset($dias[$dia]) ? $dias[$dia] : mb_strtoupper($dia, 'UTF-8');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Event::destroy($id);
        return redirect()->back()->with([
            'mensaje' => 'Se eliminó la reserva de la manera correcta',
            'icono' => 'success',
        ]);
    }

    public function reportes()
    {
        return view('admin.reservas.reportes');
    }

    public function pdf()
    {
        $configuracion = Configuracione::latest()->first();
         $eventos = Event::all();

         $pdf = \PDF::loadView('admin.reservas.pdf', compact('configuracion','eventos'));

         // Incluir la numeración de páginas y el pie de página
         $pdf->output();
         $dompdf = $pdf->getDomPDF();
         $canvas = $dompdf->getCanvas();
         $canvas->page_text(20, 800, "Impreso por: ".Auth::user()->email, null, 10, array(0,0,0));
         $canvas->page_text(270, 800, "Página {PAGE_NUM} de {PAGE_COUNT}", null, 10, array(0,0,0));
         $canvas->page_text(450, 800, "Fecha: " . \Carbon\Carbon::now()->format('d/m/Y')." - ".\Carbon\Carbon::now()->format('H:i:s'), null, 10, array(0,0,0));

         return $pdf->stream();
    }

    public function pdf_fechas(Request $request)
    {
        //$datos = request()->all();
        //return response()->json($datos);

        $configuracion = Configuracione::latest()->first();

         $fecha_inicio = $request->input('fecha_inicio');
         $fecha_fin = $request->input('fecha_fin');

         $eventos = Event::whereBetween('start',[$fecha_inicio, $fecha_fin])->get();

         $pdf = \PDF::loadView('admin.reservas.pdf_fechas', compact('configuracion','eventos','fecha_inicio','fecha_fin'));

         // Incluir la numeración de páginas y el pie de página
         $pdf->output();
         $dompdf = $pdf->getDomPDF();
         $canvas = $dompdf->getCanvas();
         $canvas->page_text(20, 800, "Impreso por: ".Auth::user()->email, null, 10, array(0,0,0));
         $canvas->page_text(270, 800, "Página {PAGE_NUM} de {PAGE_COUNT}", null, 10, array(0,0,0));
         $canvas->page_text(450, 800, "Fecha: " . \Carbon\Carbon::now()->format('d/m/Y')." - ".\Carbon\Carbon::now()->format('H:i:s'), null, 10, array(0,0,0));

         return $pdf->stream();
    }

    public function apiIndex()
    {
        // Lista todas las reservas con info de doctor y usuario
        $eventos = Event::with(['doctor', 'user'])->get();
        return response()->json($eventos);
    }

    public function apiShow($id)
    {
        // Muestra una reserva específica
        $evento = Event::with(['doctor', 'user'])->findOrFail($id);
        return response()->json($evento);
    }

    public function apiStore(Request $request)
    {
        // Misma validación base que tu store()
        $request->validate([
            'doctor_id'     => 'required|exists:doctors,id',
            'fecha_reserva' => 'required|date',
            'hora_reserva'  => 'required|date_format:H:i',
        ]);

        $doctor        = Doctor::findOrFail($request->doctor_id);
        $fecha_reserva = $request->fecha_reserva;
        $hora_reserva  = $request->hora_reserva;

        // Día en texto (Monday, Tuesday, ...) -> español MAYÚSCULA
        $dia            = date('l', strtotime($fecha_reserva));
        $dia_de_reserva = $this->traducir_dia($dia);

        // Validar horario disponible
        $horarios = Horario::where('doctor_id', $doctor->id)
            ->where('dia', $dia_de_reserva)
            ->where('hora_inicio', '<=', $hora_reserva)
            ->where('hora_fin', '>=', $hora_reserva)
            ->exists();

        if (! $horarios) {
            return response()->json([
                'message' => 'El doctor no está disponible en ese horario.',
                'errors'  => [
                    'hora_reserva' => ['El doctor no está disponible en ese horario.'],
                ],
            ], 422);
        }

        $fecha_hora_reserva = $fecha_reserva . ' ' . $hora_reserva;

        // Validar reservas duplicadas con el mismo doctor, fecha y hora
        $eventos_duplicados = Event::where('doctor_id', $doctor->id)
            ->where('start', $fecha_hora_reserva)
            ->exists();

        if ($eventos_duplicados) {
            return response()->json([
                'message' => 'Ya existe una reserva con el mismo doctor en esa fecha y hora.',
                'errors'  => [
                    'hora_reserva' => ['Ya existe una reserva con el mismo doctor en esa fecha y hora.'],
                ],
            ], 422);
        }

        // Crear evento
        $evento              = new Event();
        $evento->title       = $hora_reserva . ' ' . $doctor->especialidad;
        $evento->start       = $fecha_reserva . ' ' . $hora_reserva;
        $evento->end         = $fecha_reserva . ' ' . $hora_reserva;
        $evento->color       = '#e82216';
        $evento->user_id     = Auth::user()->id;  // Debes estar logueado
        $evento->doctor_id   = $request->doctor_id;
        $evento->consultorio_id = 1;              // Fijo como en tu código
        $evento->save();

        return response()->json([
            'message' => 'Se registró la reserva de la cita médica de manera correcta',
            'data'    => $evento->load(['doctor', 'user']),
        ], 201);
    }

    public function apiUpdate(Request $request, $id)
    {
        $evento = Event::findOrFail($id);

        // Validación similar a store()
        $request->validate([
            'doctor_id'     => 'required|exists:doctors,id',
            'fecha_reserva' => 'required|date',
            'hora_reserva'  => 'required|date_format:H:i',
        ]);

        $doctor        = Doctor::findOrFail($request->doctor_id);
        $fecha_reserva = $request->fecha_reserva;
        $hora_reserva  = $request->hora_reserva;

        $dia            = date('l', strtotime($fecha_reserva));
        $dia_de_reserva = $this->traducir_dia($dia);

        // Validar horario disponible
        $horarios = Horario::where('doctor_id', $doctor->id)
            ->where('dia', $dia_de_reserva)
            ->where('hora_inicio', '<=', $hora_reserva)
            ->where('hora_fin', '>=', $hora_reserva)
            ->exists();

        if (! $horarios) {
            return response()->json([
                'message' => 'El doctor no está disponible en ese horario.',
                'errors'  => [
                    'hora_reserva' => ['El doctor no está disponible en ese horario.'],
                ],
            ], 422);
        }

        $fecha_hora_reserva = $fecha_reserva . ' ' . $hora_reserva;

        // Validar duplicados, excluyendo el propio evento
        $eventos_duplicados = Event::where('doctor_id', $doctor->id)
            ->where('start', $fecha_hora_reserva)
            ->where('id', '!=', $evento->id)
            ->exists();

        if ($eventos_duplicados) {
            return response()->json([
                'message' => 'Ya existe una reserva con el mismo doctor en esa fecha y hora.',
                'errors'  => [
                    'hora_reserva' => ['Ya existe una reserva con el mismo doctor en esa fecha y hora.'],
                ],
            ], 422);
        }

        // Actualizar evento
        $evento->title         = $hora_reserva . ' ' . $doctor->especialidad;
        $evento->start         = $fecha_reserva . ' ' . $hora_reserva;
        $evento->end           = $fecha_reserva . ' ' . $hora_reserva;
        $evento->doctor_id     = $request->doctor_id;
        $evento->consultorio_id = 1; // igual que antes
        $evento->save();

        return response()->json([
            'message' => 'Reserva actualizada correctamente',
            'data'    => $evento->load(['doctor', 'user']),
        ]);
    }

    public function apiDestroy($id)
    {
        $evento = Event::findOrFail($id);
        $evento->delete();

        return response()->json([
            'message' => 'Se eliminó la reserva de la manera correcta',
        ]);
    }
}
