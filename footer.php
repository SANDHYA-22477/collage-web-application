<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Example</title>
    <style>
        .footer {
            width: 100%;
            height: 140px;
            
            
            background-color: #343a40; /* Dark background */
            color: white;
        }

        .footer .container {
           max-width: 2000px;
            margin: 10 auto;
            padding-top: 10px; /* Padding added to create space between container and footer */

        }

        .footer .social-icons img {
            width: 24px;
            height: 24px;
            margin: 0 10px;
        }

        .footer .social-icons a {
            color: white;
            text-decoration: none;
        }

        .footer .social-icons a:hover {
            opacity: 0.7;
        }

        .footer address {
            font-style: normal;
        }
    </style>
</head>
<body>
    <!-- Footer -->
    <footer class="footer bg-dark text-white text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p><address>Address: NBC Engineering College, Bangalore, India 560090</address></p>
                    <br>
                    <p>Copy © Powered by NBC Group's of Institutions. All rights reserved</p>
                </div>
                
                <div class="col-md-6 social-icons">
                    <br>
                    Social Media
                    <a href="#"><img src="twitter.jpg" alt="Twitter"></a>
                    <a href="#"><img src="linkedin.jpg" alt="LinkedIn"></a>
                    <a href="#"><img src="instagram.jpg" alt="Instagram"></a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
