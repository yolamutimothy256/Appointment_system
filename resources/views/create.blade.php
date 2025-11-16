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
			<h2>Book An Appointment</h2>
			<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore. </p>

			<form action="{{Route('book') }}" method="post">
			@csrf 
			
				<input type="text" placeholder="Full Name" name="fname">
				<input type="date" name="date">
				<input type="text" placeholder="Location" name="location">
				<input type="tel" placeholder="Phone Number" name="pnumber">
				<button>Make Appointment</button>
			</form>
		</div>

		<div class="left">
			<img src="{{ asset('images/img5.jpg') }}" alt="Clinic Logo">
		</div>
	</section>
</body>
</html>