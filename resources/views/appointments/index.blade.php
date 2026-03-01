@extends('layout')
@section('title', 'Appointment Management')
@section('header', 'Appointment List')

@section('content')
<div class="card shadow-sm border-0 rounded">
    <div class="card-body">
        <div class="table-responsive">
            <table id="appointment_table" class="table table-striped table-hover align-middle">
    <thead class="thead-light">
        <tr>
            <th>Date</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Doctor</th>
            <th>Motivation</th>
            <th class="text-center">Status</th> <!-- houni ajout Status -->
            <th class="text-center">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($appointments as $appointment)
        <tr>
            <td>{{ $appointment->date }}</td>
            <td>{{ $appointment->start_time }}</td>
            <td>{{ $appointment->end_time }}</td>
            <td>{{ $appointment->doctor?->name ?? 'No Doctor' }}</td>
            <td class="text-truncate" style="max-width: 250px;" title="{{ $appointment->motivation }}">
                {{ $appointment->motivation }}
            </td>


            <!-- ===== Status Column ===== -->
            <td class="text-center">
    @if($appointment->status === 'pending')
        <div class="d-flex justify-content-center gap-1 flex-wrap">
            <form action="{{ route('appointments.updateStatus', $appointment->id) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <button type="submit"
                        name="status"
                        value="confirmed"
                        class="btn btn-success btn-sm">
                    Confirm
                </button>
            </form>

            <form action="{{ route('appointments.updateStatus', $appointment->id) }}" method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <button type="submit"
                        name="status"
                        value="canceled"
                        class="btn btn-danger btn-sm">
                    Cancel
                </button>
            </form>
        </div>

    @elseif($appointment->status === 'confirmed')
        <span class="badge bg-success">Confirmed</span>

    @elseif($appointment->status === 'canceled')
        <span class="badge bg-danger">Canceled</span>
    @endif
</td>
            <!-- ===== Action Column ===== -->
            <td class="text-center">
                <a href="{{ route('appointments.edit', $appointment->id) }}" class="btn btn-sm btn-primary" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST" class="d-inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"
                            onclick="return confirm('Are you sure you want to delete this appointment?')">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
        </div>

        <!-- Floating add button -->
        <button type="button" class="btn btn-success rounded-circle shadow-lg"
                style="position: fixed; bottom: 30px; right: 30px; width: 55px; height: 55px; font-size: 28px; display: flex; align-items: center; justify-content: center;"
                data-toggle="modal" data-target="#modal_add_appointment" title="Add Appointment">
            <i class="fas fa-plus"></i>
        </button>
    </div>
</div>

@include('modals._add_appointment')

<!-- Optional JS: initialize DataTables if not already -->
<script>
    $(document).ready(function() {
        $('#appointment_table').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
        });
    });
</script>
@endsection
