@extends('layouts.app')

@section('title', 'MentalHealth & Care - Políticas de Privacidad y Confidencialidad Médica')

@section('content')

  <!-- Cabecera -->
  <section class="bg-gradient-to-b from-calma-50 to-white py-14 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
      <span class="text-xs font-bold uppercase tracking-wider text-calma-600 bg-calma-100 px-3 py-1 rounded-full">
        Seguridad Jurídica y Ética
      </span>
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 mt-3 mb-4">
        Aviso de Privacidad y Marco Ético
      </h1>
      <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
        Garantizamos el secreto profesional y la protección integral de tus datos clínicos y personales conforme a la legislación vigente y las normas oficiales de salud mental.
      </p>
    </div>
  </section>

  <!-- Contenido de las Políticas -->
  <section class="py-16 bg-arena-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
      
      <div class="bg-white p-8 sm:p-12 rounded-3xl border border-slate-200/80 shadow-sm space-y-8 text-base text-slate-600 leading-relaxed">
        
        <div>
          <div class="flex items-center gap-3 mb-2">
            <span class="w-8 h-8 rounded-xl bg-calma-100 text-calma-600 flex items-center justify-center font-bold text-sm shrink-0">1</span>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Secreto Profesional y Confidencialidad Paciente-Terapeuta</h2>
          </div>
          <p>
            Toda información verbal, escrita, diagnóstica o documental compartida durante las sesiones de evaluación y tratamiento psicológico o psiquiátrico está resguardada bajo estricto <strong>secreto profesional deontológico</strong>. Nuestros profesionales colegiados se rigen por el Código Ético del Psicólogo y los estándares médicos internacionales.
          </p>
        </div>

        <div>
          <div class="flex items-center gap-3 mb-2">
            <span class="w-8 h-8 rounded-xl bg-salvia-100 text-salvia-600 flex items-center justify-center font-bold text-sm shrink-0">2</span>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Protección de Datos Personales y Expediente Clínico</h2>
          </div>
          <p>
            En cumplimiento con la normativa de protección de datos en posesión de particulares y los lineamientos de expedientes clínicos electrónicos (NOM-004-SSA3), los datos recabados en los formularios digitales y notas de sesión son almacenados en servidores seguros con cifrado de grado médico y acceso restringido exclusivamente al terapeuta titular.
          </p>
        </div>

        <div>
          <div class="flex items-center gap-3 mb-2">
            <span class="w-8 h-8 rounded-xl bg-alivio-100 text-alivio-600 flex items-center justify-center font-bold text-sm shrink-0">3</span>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Límites Legales de la Confidencialidad</h2>
          </div>
          <p>
            El terapeuta solo podrá romper el secreto profesional en circunstancias extremas y excepcionales expresamente establecidas por la ley:
          </p>
          <ul class="list-disc pl-5 mt-2 space-y-1.5">
            <li>Existencia de riesgo grave e inminente de daño o suicidio hacia la propia persona.</li>
            <li>Amenaza inminente hacia la vida o integridad de terceras personas identificables.</li>
            <li>Casos flagrantes de abuso o maltrato físico o sexual hacia menores de edad o personas en situación de vulnerabilidad.</li>
            <li>Mandato judicial emitido por autoridad competente.</li>
          </ul>
        </div>

        <div>
          <div class="flex items-center gap-3 mb-2">
            <span class="w-8 h-8 rounded-xl bg-lavanda-100 text-lavanda-600 flex items-center justify-center font-bold text-sm shrink-0">4</span>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Políticas de Cancelación y Reprogramación de Sesiones</h2>
          </div>
          <p>
            Para garantizar la continuidad terapéutica y el respeto a la agenda de los profesionales y demás pacientes, toda reprogramación o cancelación debe comunicarse con un mínimo de <strong>24 horas de antelación</strong> a través de nuestros canales oficiales.
          </p>
        </div>

        <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
          <span class="text-sm text-slate-500">Última actualización: Enero 2026. Comité de Bioética MentalHealth Care.</span>
          <a href="{{ url('/contacto') }}" class="bg-calma-500 hover:bg-calma-600 text-white font-bold text-sm sm:text-base px-6 py-2.5 rounded-xl transition">
            Ir a Contacto
          </a>
        </div>

      </div>

    </div>
  </section>

@endsection
