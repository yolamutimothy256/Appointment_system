<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | AWAD Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">

    <div class="max-w-5xl mx-auto bg-white shadow-lg rounded-lg p-6">
	<div style="display: flex; justify-content: space-between;" class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Appointments List</h2>
	</div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @elseif(session('danger'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('danger') }}
            </div>
        @endif

        <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
           <thead class="bg-blue-500 text-white">
                <tr>
                    <th class="py-2 px-4 text-left">Full Name</th>
                    <th class="py-2 px-4 text-left">Date</th>
                    <th class="py-2 px-4 text-left">Location</th>
                    <th class="py-2 px-4 text-left">Phone Number</th>
                    <th class="py-2 px-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($appointment as $Appointment )
                <tr>
<td>{{ $appointment->id}}</td>
<td>{{ $appointment->fname}}</td>
<td>{{ $appointment->date}}</td>
<td>{{ $appointment->location}}</td>
<td>{{ $appointment->pnumber}}</td>
<td>
    <form action="{{ Route('delete',$appointment->id) }} " method="post">
@csrf
@method('DELETE')    
<button type="submit">DELETE</button>    
    </form>
    <button type="button"><a href="{{ Route('edit',$appointment->id) }}">Edit</a></button>
</td>
</tr>                
                @endforeach
            </tbody>  
    
    </table>
    </div>

</body>
</html>
