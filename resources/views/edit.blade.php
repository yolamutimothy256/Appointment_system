<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Appointments | AWAD Clinic</title>
	 {{-- ✅ Correct way --}}
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>
	<section>

		<div class="right">
			<h2>Edit Appointment</h2>
			<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore. </p>

			<form action="{{ Route('up',$appointment->id) }}}}" method="post">
			@csrf 
			@method('patch')
				<input type="text"  value="{{ $appointment->fname }}" name="fname">
				<input type="date" value="{{ $appointment->date }}"  name="date">
				<input type="text"  value="{{ $appointment->location }}" name="location">
				<input type="tel" value="{{ $appointment->pnumber }}" name="pnumber">
				<button>Update</button>
			</form>
		</div>

		<div class="left">
			<img src="{{ asset('images/img5.jpg') }}" alt="Clinic Logo">
		</div>
	</section>
</body>
</html>