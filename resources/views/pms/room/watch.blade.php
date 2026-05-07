@extends('pms.layouts.app')
@section('content')
<section class="section">
    <div class="container-fluid">
        <div class="title">
            <div class="row gx-2 align-items-center">
                <div class="col">
                    <h1 class="fs-5 mb-0">Movie Room</h1>
                </div>
                <div class="col-auto">
                    <h2>{{ $room->room_name }}</h2>
                </div>
            </div>
        </div>
        <div class="content-box p-3">


            <div class="table-responsive data-table text-nowrap">
                <table class="table align-middle">
                    <thead>
                        <tr>

                            <th>{{ $room->name }}</th>

                        </tr>
                    </thead>
                    <tbody>

                        <tr>



                                  <td>
                                 
                                        <video
                                            id="moviePlayer"
                                            width="700"
                                            controls>
                                            <source src="{{ $room->video_url }}" type="video/mp4">
                                        </video>

                                        <br><br>

                                        @if($user->id == $room->host_id)

                                        <button onclick="videoAction('play')">
                                            Play
                                        </button>

                                        <button onclick="videoAction('pause')">
                                            Pause
                                        </button>

                                        <button onclick="videoAction('stop')">
                                            Stop
                                        </button>

                                        @endif
                                    

                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>




        </div>
    </div>



</section>
<script>

let roomCode = "{{ $room->room_code }}";

let player = document.getElementById('moviePlayer');

function videoAction(action)
{
    fetch('/room/control', {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',

            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },

        body: JSON.stringify({

            room_code: roomCode,

            action: action,

            current_time: player.currentTime
        })
    });

    if(action == 'play')
    {
        player.play();
    }

    if(action == 'pause')
    {
        player.pause();
    }

    if(action == 'stop')
    {
        player.pause();

        player.currentTime = 0;
    }
}

window.Echo.channel('movie-room.' + roomCode)

.listen('.video.control', (e) => {

    console.log(e);

    player.currentTime = e.currentTime;

    if(e.action == 'play')
    {
        player.play();
    }

    if(e.action == 'pause')
    {
        player.pause();
    }

    if(e.action == 'stop')
    {
        player.pause();

        player.currentTime = 0;
    }

});

</script>
@endsection