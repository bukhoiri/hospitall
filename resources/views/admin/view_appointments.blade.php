@extends('admin.maindesign')

@section('view_appointments')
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
                    <th>Email</th>
                    <th>Submission Date</th>
                    <th>speciality</th>
                    <th>Phone</th>
                    <th>Massage</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->full_name }}</td>
                        <td>{{ $appointment->email_address }}</td>
                        <td>{{ $appointment->submission_date }}</td>
                        <td>{{ $appointment->speciality }}</td>
                        <td>{{ $appointment->number }}</td>
                        <td>{{ $appointment->massage }}</td>
                        <td>{{ $appointment->status }}</td>

                        <td>
                            <form action="{{ route('changestatus', $appointment->id) }}" method="post">
                                @csrf

                                <select name="status" id="status">
                                    <option value="accept">accept</option>
                                    <option value="in progress">in progress</option>
                                </select>

                                <input style="padding: 5px;" class="bg bg-primary" type="submit" name="submit" value="change status">
                            </form>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
