@extends('layouts.app')

@section('title', 'Calendrier des rendez-vous')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>Calendrier des rendez-vous
        </h1>
        <a href="{{ route('rendez-vous.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
            <i class="fas fa-plus mr-2"></i>Nouveau rendez-vous
        </a>
    </div>

    <div id="calendar"></div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        plugins: ['dayGrid', 'timeGrid', 'interaction', 'list'],
        initialView: 'timeGridWeek',
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        buttonText: {
            today: 'Aujourd\'hui',
            month: 'Mois',
            week: 'Semaine',
            day: 'Jour',
            list: 'Liste'
        },
        events: {{ Js::from($rendezVous->map(function($rdv) {
            return [
                'id' => $rdv->id,
                'title' => $rdv->patient->full_name . ' - Dr. ' . $rdv->medecin->last_name,
                'start' => $rdv->appointment_date->format('Y-m-d H:i:s'),
                'end' => $rdv->appointment_date->addHour()->format('Y-m-d H:i:s'),
                'color' => $rdv->status == 'scheduled' ? '#f59e0b' : ($rdv->status == 'completed' ? '#10b981' : '#ef4444'),
                'textColor' => 'white',
                'extendedProps' => [
                    'patient' => $rdv->patient->full_name,
                    'medecin' => 'Dr. ' . $rdv->medecin->first_name . ' ' . $rdv->medecin->last_name,
                    'specialty' => $rdv->medecin->specialty,
                    'status' => $rdv->status,
                    'reason' => $rdv->reason
                ]
            ];
        })) }},

        // Drag & Drop - Déplacer les rendez-vous
        editable: true,
        droppable: true,

        // Permettre le redimensionnement
        eventResizableFromStart: true,

        // Quand on déplace un rendez-vous
        eventDrop: function(info) {
            var event = info.event;
            var newStart = event.start;
            var newEnd = event.end;

            // Confirmer le déplacement
            if (confirm('Déplacer ce rendez-vous au ' + newStart.toLocaleDateString('fr-FR') + ' à ' + newStart.toLocaleTimeString('fr-FR') + ' ?')) {
                // Envoyer la requête AJAX
                $.ajax({
                    url: '{{ url("/rendez-vous") }}/' + event.id + '/move',
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        start: newStart.toISOString(),
                        end: newEnd ? newEnd.toISOString() : null
                    },
                    success: function(response) {
                        if (response.success) {
                            showNotification('success', 'Rendez-vous déplacé avec succès');
                        } else {
                            showNotification('error', 'Erreur lors du déplacement');
                            info.revert();
                        }
                    },
                    error: function() {
                        showNotification('error', 'Erreur lors du déplacement');
                        info.revert();
                    }
                });
            } else {
                info.revert();
            }
        },

        // Quand on redimensionne un rendez-vous
        eventResize: function(info) {
            var event = info.event;
            var newEnd = event.end;

            if (confirm('Modifier la durée du rendez-vous ?')) {
                $.ajax({
                    url: '{{ url("/rendez-vous") }}/' + event.id + '/resize',
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        end: newEnd.toISOString()
                    },
                    success: function(response) {
                        if (response.success) {
                            showNotification('success', 'Durée modifiée avec succès');
                        }
                    },
                    error: function() {
                        showNotification('error', 'Erreur lors de la modification');
                        info.revert();
                    }
                });
            } else {
                info.revert();
            }
        },

        // Quand on clique sur un rendez-vous
        eventClick: function(info) {
            var event = info.event;
            var props = event.extendedProps;

            // Afficher les détails dans une modale
            $('#eventModal .modal-title').text('Détails du rendez-vous');
            $('#eventModal .modal-body').html(`
                <div class="space-y-3">
                    <p><strong>Patient :</strong> ${props.patient}</p>
                    <p><strong>Médecin :</strong> ${props.medecin}</p>
                    <p><strong>Spécialité :</strong> ${props.specialty}</p>
                    <p><strong>Date :</strong> ${event.start.toLocaleDateString('fr-FR')}</p>
                    <p><strong>Heure :</strong> ${event.start.toLocaleTimeString('fr-FR')}</p>
                    <p><strong>Statut :</strong>
                        <span class="px-2 py-1 rounded-full text-xs ${
                            props.status == 'scheduled' ? 'bg-yellow-100 text-yellow-800' :
                            (props.status == 'completed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')
                        }">
                            ${props.status == 'scheduled' ? 'Programmé' : (props.status == 'completed' ? 'Effectué' : 'Annulé')}
                        </span>
                    </p>
                    ${props.reason ? `<p><strong>Motif :</strong> ${props.reason}</p>` : ''}
                    <div class="flex justify-end space-x-2 mt-4 pt-3 border-t">
                        <a href="/rendez-vous/${event.id}/edit" class="bg-green-500 text-white px-3 py-1 rounded">Modifier</a>
                        <button onclick="deleteEvent(${event.id})" class="bg-red-500 text-white px-3 py-1 rounded">Supprimer</button>
                    </div>
                </div>
            `);
            $('#eventModal').modal('show');
        },

        // Quand on clique sur une date vide
        dateClick: function(info) {
            var dateStr = info.dateStr;
            window.location.href = '{{ route("rendez-vous.create") }}?date=' + dateStr;
        },

        // Personnalisation des événements
        eventDidMount: function(info) {
            // Ajouter un tooltip
            $(info.el).tooltip({
                title: info.event.title,
                placement: 'top',
                trigger: 'hover',
                container: 'body'
            });
        }
    });

    calendar.render();

    // Fonction pour supprimer un événement
    window.deleteEvent = function(id) {
        if (confirm('Confirmer la suppression de ce rendez-vous ?')) {
            $.ajax({
                url: '{{ url("/rendez-vous") }}/' + id,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.success) {
                        showNotification('success', 'Rendez-vous supprimé avec succès');
                        location.reload();
                    }
                }
            });
        }
    };

    // Fonction pour afficher les notifications
    function showNotification(type, message) {
        var alertClass = type === 'success' ? 'bg-green-500' : 'bg-red-500';
        var notification = $(`
            <div class="fixed top-4 right-4 z-50 ${alertClass} text-white px-6 py-3 rounded-lg shadow-lg animate-fade-in">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
                ${message}
            </div>
        `);
        $('body').append(notification);
        setTimeout(function() {
            notification.fadeOut('slow', function() {
                $(this).remove();
            });
        }, 3000);
    }
});
</script>

<!-- Modal pour les détails -->
<div class="modal fade" id="eventModal" tabindex="-1" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content rounded-lg">
            <div class="modal-header bg-blue-600 text-white p-4 rounded-t-lg">
                <h5 class="modal-title text-lg font-bold">Détails</h5>
                <button type="button" class="text-white hover:text-gray-200" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-4"></div>
            <div class="modal-footer p-4 border-t">
                <button type="button" class="bg-gray-500 text-white px-4 py-2 rounded" data-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- Styles additionnels -->
<style>
    .fc-event {
        cursor: move;
        border-radius: 4px;
        padding: 2px 4px;
        font-size: 12px;
    }

    .fc-event:hover {
        opacity: 0.8;
    }

    .fc-daygrid-day {
        cursor: pointer;
    }

    .fc-daygrid-day:hover {
        background-color: #f3f4f6;
    }

    .animate-fade-in {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .modal-dialog {
        max-width: 500px;
        width: 90%;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        overflow: hidden;
    }
</style>
@endpush
