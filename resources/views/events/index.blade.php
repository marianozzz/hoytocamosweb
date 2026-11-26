@extends('layouts.app')

@section('title', 'Calendario de eventos — HoyTocamos')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h1 class="display-5 fw-bold mb-1">Calendario</h1>
                <p class="text-muted mb-0">Todas las fechas de la escena under.</p>
            </div>
            <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-journal-text me-1"></i> Ver noticias
            </a>
        </div>

        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-0">
                <div id="calendar"></div>
            </div>
        </div>
    </div>

    {{-- FullCalendar CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/main.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.15/main.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.15/main.min.css">

    {{-- Personalización --}}
    <style>
        /* ---------- Toolbar ---------- */
        .fc .fc-toolbar {
            background: var(--ht-dark);
            padding: 1rem 1.25rem;
            margin: 0;
            color: #fff;
        }

        .fc .fc-toolbar-title {
            font-weight: 700;
            color: #fff !important;
            font-size: 1.25rem;
            text-transform: capitalize;
            letter-spacing: -0.02em;
        }

        .fc .fc-button-primary {
            background-color: transparent !important;
            border: 1px solid rgba(255, 255, 255, 0.25) !important;
            color: #fff !important;
            border-radius: 999px !important;
            font-weight: 600 !important;
            font-size: .8rem !important;
            padding: .4rem .9rem !important;
            text-transform: capitalize;
            transition: all .2s ease;
        }

        .fc .fc-button-primary:hover {
            background-color: var(--ht-magenta) !important;
            border-color: var(--ht-magenta) !important;
            color: #fff !important;
        }

        .fc .fc-button-primary:not(:disabled).fc-button-active,
        .fc .fc-button-primary:not(:disabled):active {
            background-color: var(--ht-magenta) !important;
            border-color: var(--ht-magenta) !important;
            color: #fff !important;
        }

        .fc .fc-button-primary:disabled {
            opacity: .4;
        }

        /* ---------- Cabecera de días ---------- */
        .fc-theme-standard th {
            background: rgba(230, 0, 126, 0.06);
            border-color: #e9ecef !important;
            padding: .6rem 0;
        }

        .fc .fc-col-header-cell-cushion {
            color: var(--ht-dark);
            font-weight: 700;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            text-decoration: none;
        }

        /* ---------- Celdas ---------- */
        .fc-theme-standard td {
            border-color: #e9ecef !important;
        }

        .fc .fc-daygrid-day {
            transition: background-color .15s ease;
        }

        .fc .fc-daygrid-day:hover {
            background-color: rgba(230, 0, 126, 0.03);
        }

        .fc .fc-daygrid-day-number {
            color: var(--ht-dark);
            font-weight: 600;
            font-size: .85rem;
            padding: .4rem .6rem;
            text-decoration: none;
        }

        .fc .fc-day-today {
            background-color: transparent !important;
        }

        .fc .fc-day-today .fc-daygrid-day-number {
            background-color: var(--ht-magenta);
            color: #fff;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: .25rem;
        }

        /* ---------- Eventos ---------- */
        .fc .fc-daygrid-event {
            border-radius: 999px !important;
            padding: .15rem .5rem !important;
            font-size: .72rem !important;
            font-weight: 600 !important;
            border: none !important;
            margin: 1px 4px !important;
        }

        .fc .fc-daygrid-event .fc-event-title {
            font-weight: 600;
        }

        /* ---------- "+ más" ---------- */
        .fc .fc-daygrid-more-link {
            font-size: .72rem;
            font-weight: 700;
            color: var(--ht-magenta);
            text-decoration: none;
            padding: .15rem .5rem;
        }

        .fc .fc-daygrid-more-link:hover {
            text-decoration: underline;
        }

        /* ---------- Popover de "+ más" ---------- */
        .fc .fc-popover {
            border-radius: 12px;
            border: 1px solid #e9ecef;
            box-shadow: 0 12px 32px rgba(0, 0, 0, .12);
            overflow: hidden;
        }

        .fc .fc-popover-header {
            background: var(--ht-dark);
            color: #fff;
            border-radius: 0;
            font-weight: 600;
            padding: .6rem .9rem;
        }

        .fc .fc-popover-title {
            font-weight: 700;
        }

        .fc .fc-popover-close {
            color: #fff;
            opacity: .7;
        }

        .fc .fc-popover-close:hover {
            opacity: 1;
        }

        .fc .fc-popover-body {
            padding: .5rem;
            background: #fff;
        }

        .fc .fc-popover-body .fc-daygrid-event {
            margin: .25rem 0 !important;
        }

        /* ---------- Vista semana/lista ---------- */
        .fc .fc-timegrid-slot {
            border-color: #e9ecef !important;
        }

        .fc .fc-list-day-cushion {
            background: rgba(230, 0, 126, 0.06);
        }

        .fc .fc-list-event:hover td {
            background-color: rgba(230, 0, 126, 0.03);
        }

        .fc-theme-standard .fc-scrollgrid {
            border-color: #e9ecef !important;
            border-left: none !important;
            border-right: none !important;
        }
    </style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

    const calendar = new window.FullCalendar.Calendar(calendarEl, {
        plugins: [
            window.FullCalendar.dayGridPlugin,
            window.FullCalendar.timeGridPlugin,
            window.FullCalendar.listPlugin,
            window.FullCalendar.interactionPlugin,
        ],
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listMonth'
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            list: 'Lista'
        },
        events: '{{ route('events.feed') }}',

        // Limitar eventos visibles por celda
        dayMaxEvents: 3,
        moreLinkText: function(n) {
            return '+' + n + ' más';
        },
        moreLinkClick: 'popover',

        eventClick: function (info) {
            info.jsEvent.preventDefault();
            if (info.event.url) {
                window.location.href = info.event.url;
            }
        },
        eventDidMount: function (info) {
            const props = info.event.extendedProps;
            if (props.venue) {
                info.el.setAttribute('title', props.venue + (props.city ? ' — ' + props.city : ''));
            }
        },
        height: 'auto',
        firstDay: 1,
        slotMinTime: '18:00:00',
        slotMaxTime: '23:59:00',
    });

    calendar.render();
});
</script>
@endpush