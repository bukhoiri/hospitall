@extends('admin.maindesign')
@section('add_doctors')
    
    <form action="{{ route('post_add_doctor') }}" method="post" enctype="multipart/form-data">
        @csrf

        @if(session('doctor_addmessage'))
            <div class="bg bg-primary">
                {{ session('doctor_addmessage') }}
            </div>
        @endif

        <div>
            <input type="text" name="doctors_name" placeholder="Enter Doctor's Name here!">
        </div><br><br>

        <div>
            <input type="text" name="doctors_phone" placeholder="Enter Doctor's Phone Number here!">
        </div><br><br>

        <div>
            <input type="text" name="speciality" placeholder="Enter Doctor's speciality here!">
        </div><br><br>

        <div>
            <input type="text" name="room_number" placeholder="Enter Doctor's room number here!">
        </div><br><br>

        <div>
            <label style="border-radius: 12px; padding: 8px;" class="bg bg-primary" for="doctor_image">
                Upload Doctor's Image here!
            </label><br>
            <input type="file" name="doctor_image" id="doctor_image">
        </div><br><br>

        <div>
            <input type="submit" name="submit" value="add doctor">
        </div><br><br>
    </form>

@endsection
