<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Now</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Inter font is already linked, just need to set it on the body */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%); /* Subtle gradient background */
        }

        /* Custom styles for the form card */
        .card-shadow {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Styles for form inputs and textareas */
        .form-input {
            transition: all 0.2s ease-in-out;
        }

        .form-input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5), inset 0 2px 4px rgba(0,0,0,0.06); /* Blue focus ring and subtle inner shadow */
            border-color: #3b82f6;
        }

        /* Styles for the submit button */
        .submit-button {
            background-image: linear-gradient(to right, #3b82f6, #60a5fa);
            transition: all 0.3s ease;
        }

        .submit-button:hover {
            transform: translateY(-2px); /* Lift button on hover */
            box-shadow: 0 8px 15px rgba(59, 130, 246, 0.3);
        }

        .submit-button:active {
            transform: translateY(0); /* Press down effect */
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="bg-white p-8 rounded-lg card-shadow w-full max-w-md">
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Book Your Ride</h2>

        <form action="controller/booking.php" method="POST" class="space-y-6">
            
            <!-- Removed PHP, using a placeholder value for vehicle_id -->
            <input type="hidden" name="vehicle_id" value="12345">

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="name" name="name" required
                        class="form-input mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" id="email" name="email" required
                        class="form-input mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out">
            </div>
            <div>
                <label for="pickup_location" class="block text-sm font-medium text-gray-700 mb-1">Pickup Location</label>
                <input type="text" id="pickup_location" name="location" required
                        class="form-input mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input type="tel" id="phone" name="number"
                        class="form-input mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out">
            </div>

            <div>
                <label for="pickup_date" class="block text-sm font-medium text-gray-700 mb-1">Pickup Date</label>
                <input type="date" id="pickup_date" name="pickup" required
                        class="form-input mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out">
            </div>

            <div>
                <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                <input type="date" id="due_date" name="due" required
                        class="form-input mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out">
            </div>

            <div>
                <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Additional Message</label>
                <textarea id="message" name="message" rows="3"
                                class="form-input mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out"></textarea>
            </div>

            <div>
                <button type="submit" name="button"
                        class="submit-button w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-lg font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                    Confirm Booking
                </button>
            </div>
        </form>
    </div>

</body>
</html>
