@extends('admin.maindesign')

@section('view_doctors')

<style>
    .table-container {
        width: 95%; 
        margin: auto;
        margin-top: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background-color: lightblue;
        padding: 10px;
        text-align: left;
    }

    td {
        padding: 10px;
        color: white;
    }

    /* Style tombol agar sama besar */
    .btn-action {
        padding: 8px 12px;
        text-decoration: none;
        border-radius: 5px;
        color: white;
        display: inline-block;
        margin-right: 6px;
    }
</style>

<div class="table-container">
    <table>
        <thead>
            <tr style="background-color: lightblue;">
                <th>Name</th>
                <th>Phone</th>
                <th>Speciality</th>
                <th>Room No.</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($doctors as $doctor)
            <tr>
                <td>{{$doctor->doctors_name}}</td>
                <td>{{$doctor->doctors_phone}}</td>
                <td>{{$doctor->speciality}}</td>
                <td>{{$doctor->room_number}}</td>

                <td>
                    <img style="width: 100px; height: 100px;"
                         src="{{ asset('project_img/' . $doctor->doctor_image) }}"
                         alt="{{ $doctor->doctor_image }}">
                </td>

                <td>
                    <!-- Delete button -->
                    <a class="btn-action bg bg-danger"
                       href="{{ route('delete_doctor',$doctor->id) }}"
                       onclick="return confirm('Are you sure?')">
                       Delete
                    </a>

                    <!-- Update button (route tetap sama seperti kamu punya) -->
                    <a class="btn-action bg bg-primary"
                       href="{{ route('update_doctor',$doctor->id) }}">
                       Update
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
