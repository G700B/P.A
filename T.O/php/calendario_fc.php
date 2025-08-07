<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Calendario Barbería</title>

  <!-- Estilos FullCalendar -->
  <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.8/main.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.8/main.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.8/main.min.css" rel="stylesheet">

  <!-- Import map -->
  <script type="importmap">
  {
    "imports": {
      "@fullcalendar/core": "https://cdn.skypack.dev/@fullcalendar/core@6.1.8",
      "@fullcalendar/daygrid": "https://cdn.skypack.dev/@fullcalendar/daygrid@6.1.8",
      "@fullcalendar/timegrid": "https://cdn.skypack.dev/@fullcalendar/timegrid@6.1.8",
      "@fullcalendar/interaction": "https://cdn.skypack.dev/@fullcalendar/interaction@6.1.8",
      "@fullcalendar/core/locales/es": "https://cdn.skypack.dev/@fullcalendar/core/locales/es"
    }
  }
  </script>

  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #fff;
    }

    #calendar {
      max-width: 1000px;
      margin: 40px auto;
    }

    .cancel-btn {
      display: inline-block;
      background-color: #dc3545;
      color: white;
      padding: 2px 6px;
      margin-top: 5px;
      font-size: 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .fc {
      font-size: 14px;
    }
  </style>
</head>
<body>

<div id="calendar"></div>

<script type="module">
  import { Calendar } from '@fullcalendar/core';
  import dayGridPlugin from '@fullcalendar/daygrid';
  import timeGridPlugin from '@fullcalendar/timegrid';
  import interactionPlugin from '@fullcalendar/interaction';
  import esLocale from '@fullcalendar/core/locales/es';

  document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const calendar = new Calendar(calendarEl, {
      plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
      locale: esLocale,
      initialView: 'dayGridMonth',
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
      },

      hiddenDays: [0], 

      events: 'cargar_eventos.php',

    
      eventClick: function(info) {
        const date = info.event.start;
        calendar.changeView('timeGridDay', date);
      },

      //  cancelar turno 
      eventContent: function (arg) {
        const title = document.createElement('div');
        title.innerText = arg.event.title;

        const cancelBtn = document.createElement('button');
        cancelBtn.innerText = 'Cancelar';
        cancelBtn.classList.add('cancel-btn');
        cancelBtn.onclick = function (e) {
          e.stopPropagation();
          if (confirm("¿Estás seguro de cancelar este turno?")) {
            window.location.href = `cancelar_turno.php?id=${arg.event.id}`;
          }
        };

        return { domNodes: [title, cancelBtn] };
      }
    });

    calendar.render();
  });
</script>

</body>
</html>
