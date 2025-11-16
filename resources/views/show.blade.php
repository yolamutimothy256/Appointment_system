<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Details | AWAD Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 py-10">

    <div class="max-w-xl mx-auto bg-white shadow-lg rounded-lg p-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">🧾 Appointment Details</h2>

        <div class="space-y-4">
            <p><strong>Full Name:</strong> {{ $appointment->fname }}</p>
            <p><strong>Date:</strong> {{ $appointment->date }}</p>
            <p><strong>Location:</strong> {{ $appointment->location }}</p>
            <p><strong>Phone Number:</strong> {{ $appointment->pnumber }}</p>
        </div>

        <div class="mt-6 flex justify-between">
            <a href="{{ route('appointments.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back</a>
            <a href="{{ route('appointments.edit' , $appointment->id) }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Edit</a>
            <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Delete this appointment?')" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                    Delete
                </button>
            </form>
        </div>
    </div>

</body>
</html>
