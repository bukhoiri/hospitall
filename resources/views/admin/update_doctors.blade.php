@extends('admin.maindesign')
<base href="/public">
@section('view_doctors')
    <form action="{{ route('post_update_doctor',$doctor->id)}}" method="post" enctype="multipart/form-data">
        @csrf

        @if(session('doctor_updatemessage'))
            <div class="bg bg-primary">
                {{ session('doctor_updatemessage') }}
            </div>
        @endif

        <div>
            <input type="text" name="doctors_name" value="{{$doctor->doctors_name}}">
        </div><br><br>

        <div>
            <input type="text" name="doctors_phone" value="{{$doctor->doctors_phone}}">
        </div><br><br>

        <div>
            <input type="text" name="speciality" value="{{$doctor->speciality}}">
        </div><br><br>

        <div>
            <input type="text" name="room_number" value="{{$doctor->room_number}}">
        </div><br><br>
        <div>
            <label style="border-radius: 12px; padding: 8px;" class="bg bg-primary" for="doctor_image">
               Old image
            </label><br>
            <img style="width: 100px;" src="{{ asset('project_img/'.$doctor->doctor_image) }}" alt="{{$doctor->doctor_image}}">
        </div><br><br>
        <div>
            <label style="border-radius: 12px; padding: 8px;" class="bg bg-primary" for="doctor_image">
                Upload Doctor's Image here!
            </label><br>
            <input type="file" name="doctor_image" id="doctor_image">
        </div><br><br>

        <div>
            <input type="submit" name="submit" value="update doctor">
        </div><br><br>
    </form>
@endsection