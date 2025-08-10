<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About AutoSage - Your Vehicle Rental Partner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
      body {
        font-family: 'Heebo', sans-serif; /* Consistent with dashboard */
        background-color: #f0f8ff; /* Light blue background */
        color: #343a40; /* Default text color */
        padding-top: 70px; /* Add padding to body to prevent content from being hidden by fixed navbar */
    }

    /* Main H1 for the page (outside about-container) */
    h1 {
        margin: 30px 0 20px;
        text-align: center;
        font-weight: 800; /* Extra bold */
        color: #007bff; /* Vibrant blue heading color */
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1); /* Slight text shadow */
        font-size: 2.5rem; /* Smaller for a more compact look, consistent with home.php */
    }

    /* Navigation Styling */
    .navbar {
        background-color: #0d6efd; /* Consistent blue from home.php, not #007bff */
        box-shadow: 0 2px 8px rgba(0,0,0,0.1); /* Subtle shadow for depth */
        position: fixed; /* Make the navbar fixed at the top */
        top: 0;
        width: 100%;
        z-index: 1030; /* Ensure it stays above other content */
        padding-top: 0.5rem; /* Slightly reduced padding */
        padding-bottom: 0.5rem; /* Slightly reduced padding */
    }

    .navbar-brand {
        font-size: 1.6rem; /* Slightly larger brand name */
        font-weight: 700;
        color: white !important;
        transition: color 0.3s ease;
    }
    .navbar-brand:hover {
        color: rgba(255, 255, 255, 0.9) !important;
    }

    .nav-link {
        color: white !important;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.3s ease, background-color 0.3s ease; /* Added background transition */
        padding: 0.4rem 0.8rem; /* Smaller padding for links */
        border-radius: 5px; /* Slightly rounded corners for hover effect */
    }

    .nav-link:hover {
        color: #fff !important; /* Keep white on hover */
        background-color: rgba(255, 255, 255, 0.15); /* Light background on hover */
    }

    .nav-link.active {
        font-weight: bold;
        text-decoration: none; /* Removed underline from active to match hover style */
        background-color: rgba(255, 255, 255, 0.2); /* More prominent background for active link */
    }

    /* Footer Styling */
    footer {
        background-color: #343a40; /* Dark grey footer */
        color: white;
        text-align: center;
        padding: 20px 0; /* More padding */
        margin-top: 60px; /* More space above footer */
        font-size: 0.9rem;
    }
    footer a {
        color: #007bff; /* Link color in footer */
        text-decoration: none;
    }
    footer a:hover {
        text-decoration: underline;
    }

    /* About Us Section Styling (Colorful) - existing styles */
    .about-container {
        background-color: #fff;
        padding: 45px; /* Increased padding */
        margin-top: 40px;
        border-radius: 15px; /* More rounded corners */
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1); /* Stronger, softer shadow */
        font-family: 'Heebo', sans-serif;
        border-left: 5px solid #007bff; /* Colorful border on the left */
        /* text-align: justify; - Removed to allow for better line breaks on all screens */
    }

    /* This H1 is inside the about-container, so it keeps its specific color */
    .about-container h1 {
        color: #28a745; /* Green for the main About Us heading inside the container */
        font-size: 2.2rem; /* Adjusted to be slightly smaller than the main page H1 */
        margin-bottom: 25px; /* Added more space below this heading */
        letter-spacing: 0.05em; /* Add slight letter spacing */
        line-height: 1.2;
    }

    .about-container h4 {
        margin-top: 35px; /* More space above subheadings */
        color: #ffc107; /* Yellow/amber for subheadings */
        font-weight: 700; /* Bolder subheadings */
        border-bottom: 3px dotted #6c757d; /* Dotted line below subheadings */
        padding-bottom: 8px;
        margin-bottom: 15px;
        font-size: 1.6rem; /* Slightly larger subheading */
        letter-spacing: 0.03em; /* Slight letter spacing */
    }

    .about-container p,
    .about-container ul {
        font-size: 1.05rem;
        line-height: 1.8; /* Increased line height for readability */
        color: #555;
        margin-bottom: 20px; /* Add more space between paragraphs */
        text-align: left; /* Ensure left alignment for better readability on all devices */
        /* text-indent: 1.5em; /* Optional: Adds a slight indent to the first line of paragraphs */
    }

    .about-container p:first-of-type {
        font-weight: 500; /* Make the intro paragraph slightly bolder */
        font-style: italic; /* Italicize the intro for a welcoming feel */
        color: #333; /* Slightly darker for emphasis */
    }

    .about-container ul {
        list-style-type: square; /* Use squares for list items */
        padding-left: 30px; /* More indent for list */
        margin-bottom: 30px; /* More space after list */
    }

    .about-container ul li {
        margin-bottom: 12px; /* More space between list items */
        color: #495057; /* Slightly darker list item text */
        line-height: 1.6; /* Improve line spacing within list items */
        transition: transform 0.2s ease-in-out; /* Add subtle hover effect */
    }
    .about-container ul li:hover {
        transform: translateX(5px); /* Move item slightly on hover */
        color: #007bff; /* Change color on hover */
    }

    .about-container strong {
        color: #007bff; /* Highlight important words */
        font-weight: 700; /* Make strong text bolder */
        text-decoration: underline; /* Add underline for strong words */
        text-underline-offset: 3px;
        transition: color 0.3s ease;
    }
    .about-container strong:hover {
        color: #0056b3; /* Darker blue on hover for strong words */
    }

    .about-container .text-center.mt-5 p {
        color: #dc3545; /* Red for the closing statement */
        font-size: 1.2rem; /* Make it slightly larger */
        font-style: italic; /* Italicize for a softer touch */
        font-weight: 600; /* Make it bolder */
        padding: 15px 20px; /* Add padding */
        border: 2px dashed #dc3545; /* Add a dashed border */
        border-radius: 10px; /* Rounded corners */
        background-color: rgba(220, 53, 69, 0.05); /* Very light red background */
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); /* Subtle shadow */
    }

    @media (max-width: 768px) {
        body {
            padding-top: 56px; /* Adjust padding for smaller screens if navbar height changes */
        }
        /* Main H1 for the page */
        h1 {
            font-size: 2rem;
            margin-bottom: 20px; /* Added margin-bottom for better spacing on mobile */
        }
        .navbar-brand {
            font-size: 1.4rem; /* Adjust brand font size on mobile */
        }
        .nav-link {
            padding: 0.3rem 0.6rem; /* Further reduce padding for links on mobile */
            font-size: 0.95rem; /* Adjust font size on mobile */
        }
        .about-container {
            padding: 25px;
            margin-top: 20px;
            border-radius: 10px;
            border-left-width: 3px;
            /* text-align: left; /* Don't justify on small screens, can look bad */
        }
        /* H1 inside about-container */
        .about-container h1 {
            font-size: 1.8rem; /* Further reduced for smaller screens */
            margin-bottom: 15px;
        }
        .about-container h4 {
            font-size: 1.3rem;
            margin-top: 25px;
        }
        .about-container p,
        .about-container ul {
            font-size: 1rem;
            line-height: 1.6; /* Adjust line height for mobile */
            margin-bottom: 15px; /* Adjust spacing for mobile */
        }
        .about-container .text-center.mt-5 p {
            font-size: 1rem; /* Adjust closing statement font for mobile */
            padding: 10px 15px;
        }
    }

    </style>
  </head>
  <body>

    <h1>About AutoSage</h1>

      <nav class="navbar navbar-expand-lg">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">AutoSage</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="product.php">Vehicles</a></li>
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="about.php">About Us</a></li>
          </ul>
          </div>
      </div>
    </nav>


    <div class="container mt-5">
      <div class="about-container">
        

          <p>
            Welcome to <strong>AutoSage</strong> — your premier destination for reliable, convenient, and affordable vehicle rentals.
            We ignited our engine in <strong>2023</strong> with a singular vision: to revolutionize how you experience mobility, offering a seamless and stress-free way to rent the perfect vehicle for any adventure, business trip, or daily commute.
          </p>

          <h4 class="mt-5">Our Mission</h4>
          <p>
            Our mission is to empower your journey by providing an extensive, well-maintained fleet of vehicles, flexible rental solutions, and an intuitive platform that connects you to your ideal ride with just a few clicks. We are committed to making vehicle rental effortless and accessible for everyone.
          </p>

          <h4 class="mt-5">Why Choose AutoSage?</h4>
          <ul>
            <li>Diverse Fleet: From fuel-efficient compacts to spacious SUVs and luxury sedans, find the perfect vehicle for every need.</li>
            <li>Transparent Pricing:Enjoy competitive rates with no hidden fees, ensuring you always know what you're paying.</li>
            <li>Effortless Booking:Our user-friendly online platform makes booking quick, easy, and secure.</li>
            <li>Reliability & Safety:Every vehicle in our fleet undergoes rigorous maintenance checks and cleaning for your peace of mind.</li>
            <li>Flexible Options:Choose from various rental durations, convenient pick-up/drop-off locations, and tailored packages.</li>
            <li>Dedicated Support:Our 24/7 customer service team is always ready to assist you, ensuring a smooth rental experience from start to finish.</li>
          </ul>

          <div class="text-center mt-5">
            <p>At AutoSage, we're not just renting cars; we're driving experiences. Get ready to hit the road with confidence!</p>
          </div>
      </div>
    </div>


    <footer>
      <p>&copy; 2025 AutoSage. All Rights Reserved. Designed by Moksha.</p> </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>