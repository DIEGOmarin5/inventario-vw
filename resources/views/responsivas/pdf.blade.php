<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Responsiva - {{ $responsiva['folio_responsiva'] ?? 'Sin folio' }}</title>
  <style>
    /* Estilos simples, pensados para PDF (Dompdf) */
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color:#111; }
    h1 { font-size: 14px; margin: 0 0 8px 0; text-align:center; }
    h2 { font-size: 12px; margin: 12px 0 6px 0; }
    p { margin: 6px 0; line-height: 1.35; text-align: justify; }
    .small { font-size: 10px; }
    .section { margin-top: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 6px; }
    th, td { border: 1px solid #000; padding: 6px; vertical-align: top; }
    th { background: #f2f2f2; text-align: left; }
    .no-border td { border: none; }
    .right { text-align: right; }
    .center { text-align: center; }
    .signature-box { height: 70px; }
  </style>
</head>
<body>

  {{-- Encabezado --}}
  <h1>CARTA RESPONSIVA – Folio {{ $responsiva['folio_responsiva'] ?? '' }}</h1>

  <p class="center"><strong>Política sobre el uso de programas, equipos y accesorios</strong></p>

  {{-- Texto "Recibo ..." (EDITABLE) --}}
  <p>
    Recibo <strong>{{ $responsiva['recibo_descripcion'] ?? '____________________' }}</strong>
    descritos en esta responsiva, como herramienta de trabajo. Manifestando que usaré,
    destinaré única y exclusivamente para el desempeño de mis funciones y actividades
    encomendadas por la empresa Grupo DG.
  </p>

  {{-- Cuerpo de políticas (texto del machote) --}}
  <p>
    Según las leyes de derechos de autor, las personas implicadas en la reproducción ilegal de software
    pueden ser demandadas por daños y perjuicios y enfrentar penas criminales, incluyendo multas y prisión.
    Grupo DG no permite la duplicación ilegal de software. Los empleados que realicen adquieran o usen copias
    no autorizadas de programas de computadoras será sancionados según las circunstancias. Esta conducta puede
    ser motivo de rescisión de contrato laboral.
  </p>

  <p>
    Cualquier duda sobre si un empleado puede copiar instalar o usar un programa de computadora deberá ser preguntado
    al responsable del área de sistemas. En caso contrario la responsabilidad recae directamente sobre el empleado
    designado a dicho equipo de cómputo.
  </p>

  <p>
    Todas las contraseñas otorgadas son confidenciales personales e intransferibles y es absoluta responsabilidad
    del empleado el buen o mal uso que se les dé, así mismo el equipo telefónico si es el caso que se otorgue,
    así como a su vez el uso del servicio de internet que se le otorgue con las restricciones para la realización
    de sus tareas diarias.
  </p>

  <p>
    En el momento en que se me sea requerida por parte de Grupo DG, me comprometo a entregar a ésta el equipo de cómputo y
    software mencionados, en las mismas condiciones en que los recibo, sin más deterioro que el ocasionado por el uso normal
    y el transcurso del tiempo.
  </p>

  <p>
    La información procesada por los usuarios con fines laborales es propiedad de Grupo DG y por tanto de carácter confidencial,
    el mal uso de dicha información como su publicación sustracción o desvío, será causa de sanciones que el gerente de área o
    el representante legal designen dependiendo el nivel de gravedad.
  </p>

  <p>
    El empleado es conocedor de que el equipo de cómputo será auditado por el área de sistemas en cualquier instancia que se
    requiera para asegurar la integridad de la Empresa GrupoDG.
  </p>

  <p>
    En caso de algún percance, ya sea robo, extravió, o que el equipo sufra algún derrame de líquido avisar primeramente al área
    de sistemas, para que ellos me comenten el proceso que se debe realizar.
  </p>

  <p>
    He recibido información sobre las políticas que Grupo DG. Dispone con respecto al uso del software y convengo en cumplirlas,
    así como la aceptación del Software instalado en el equipo de cómputo asignado para realizar mis tareas. Así mismo declaro
    me responsabilizo de las aplicaciones de Software sin licencia y previa autorización, deslindando a Grupo DG de toda acción
    legal que esto ocasione.
  </p>

  <p>
    Para el caso de terminación de la relación laboral por cualquier causa, o bien que me sea requerido el equipo en cualquier momento,
    me obligó a entregar inmediatamente el equipo asignado. Y en el evento de que dicho equipo no lo entregue en el momento que me sea
    requerido por la empresa, o entregándolo esté presente algún daño, ya sea intencional, o negligencia inexcusable, me obligo a cubrir
    el pago de los daños o perjuicios ocasionados, autorizando que me sea descontado de mi pago de salarios o bien me sea descontado de mi
    finiquito en caso de terminación de la relación laboral.
  </p>

  <p>
    En virtud de lo anterior, desde ahora me hago sabedor del contenido de esta responsiva, por lo que me responsabilizo de las consecuencias
    por el mal uso, daño provocado o indebida disposición de los hardware descritos, comprometiéndome a pagar cualquier sanción, multa, daño o
    perjuicio ocasionado por mi negligencia o mala fe, obligándome a responder de ello ante la propia sociedad o ante cualquier tercero que en
    su caso resulte afectado.
  </p>

  <p><strong>La presente responsiva la firmó de conformidad habiendo leído su contenido.</strong></p>

  {{-- Tabla: Descripción del Equipo --}}
  <div class="section">
    <h2>Descripción del Equipo:</h2>
    <table>
      <thead>
        <tr>
          <th>Tipo</th>
          <th>Marca</th>
          <th>Modelo</th>
          <th>Características</th>
          <th>No. Serie</th>
          <th>Proveedor</th>
          <th>Precio Total</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{ $equipo['tipo'] ?? ($activo['categoria'] ?? '') }}</td>
          <td>{{ $equipo['marca'] ?? ($activo['marca'] ?? '') }}</td>
          <td>{{ $equipo['modelo'] ?? ($activo['modelo'] ?? '') }}</td>
          <td>{{ $equipo['caracteristicas'] ?? ($activo['caracteristicas'] ?? '') }}</td>
          <td>{{ $equipo['numero_serie'] ?? ($activo['numero_serie'] ?? '') }}</td>
          <td>{{ $equipo['proveedor'] ?? ($activo['proveedor'] ?? '') }}</td>
          <td>{{ $equipo['precio_total'] ?? ($activo['costo'] ?? '') }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  {{-- Tabla: Descripción de Software --}}
  <div class="section">
    <h2>Descripción de Software</h2>
    <table>
      <thead>
        <tr>
          <th>Software</th>
          <th>Versión</th>
          <th>Licencias</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{ $software['nombre'] ?? 'Interno' }}</td>
          <td>{{ $software['version'] ?? 'B/N' }}</td>
          <td>{{ $software['licencias'] ?? 'Propia' }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  {{-- Tabla: Datos de Agencia --}}
  <div class="section">
    <h2>Datos de Agencia</h2>
    <table>
      <thead>
        <tr>
          <th>Agencia</th>
          <th>N° Agencia</th>
          <th>Departamento</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{ $agencia['nombre'] ?? '' }}</td>
          <td>{{ $agencia['numero'] ?? '' }}</td>
          <td>{{ $agencia['departamento'] ?? '' }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  {{-- Tabla: Firma del Usuario --}}
  <div class="section">
    <h2>Firma del Usuario</h2>
    <table>
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Puesto</th>
          <th>Firma</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{ $usuario['nombre'] ?? ($asignacion['asignado_a'] ?? '') }}</td>
          <td>{{ $usuario['puesto'] ?? '' }}</td>
          <td class="signature-box">
            @if(!empty($responsiva['firma_base64']))
              <img src="{{ $responsiva['firma_base64'] }}" alt="Firma" style="height:60px;">
            @elseif(!empty($responsiva['firma_path']))
              <img src="{{ public_path($responsiva['firma_path']) }}" alt="Firma" style="height:60px;">
            @else
              {{-- Espacio para firma --}}
            @endif
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  {{-- Firmas finales --}}
  <div class="section">
    <table>
      <tbody>
        <tr>
          <td class="center signature-box"></td>
          <td class="center signature-box"></td>
          <td class="center signature-box"><strong>{{ $firmas['responsable_sistemas'] ?? 'Dante Alan Martinez' }}</strong></td>
        </tr>
        <tr>
          <td class="center small">Nombre y firma de Gerente de Área</td>
          <td class="center small">Nombre y firma de Gerente Operativo o General</td>
          <td class="center small">Firma de responsable de Sistemas</td>
        </tr>
      </tbody>
    </table>
  </div>

</body>
</html>
