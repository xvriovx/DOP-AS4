<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOP-AS4</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #14052f;
            color: white;
        }

        .navbar {
            background-color: #1d0b45;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            color: #66e6ff;
            font-size: 32px;
        }

        .navbar ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .navbar ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 60px 40px;
            background: linear-gradient(to right, #1a0b4f, #12063a);
            flex-wrap: wrap;
        }

        .hero-text {
            width: 50%;
            min-width: 280px;
        }

        .hero-text h2 {
            font-size: 48px;
            color: #c89bff;
            margin-bottom: 20px;
        }

        .hero-text p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 25px;
            color: #ddd;
        }

        .hero-text a {
            display: inline-block;
            background-color: #66e6ff;
            color: #14052f;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .hero-image {
            width: 40%;
            min-width: 260px;
            text-align: center;
        }

        .hero-image img {
            width: 100%;
            max-width: 400px;
            border-radius: 20px;
        }

        .section {
            padding: 50px 40px;
        }

        .section h2 {
            font-size: 32px;
            color: #66e6ff;
            margin-bottom: 15px;
        }

        .section p {
            font-size: 17px;
            color: #ddd;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background-color: #24115c;
            border-radius: 15px;
            padding: 20px;
            width: 30%;
            min-width: 250px;
            box-shadow: 0 0 10px rgba(102, 230, 255, 0.2);
        }

        .card h3 {
            color: #c89bff;
            margin-bottom: 10px;
        }

        .card p {
            color: #eee;
            font-size: 15px;
            line-height: 1.5;
        }

        .footer {
            background-color: #1d0b45;
            text-align: center;
            padding: 20px;
            margin-top: 30px;
            color: #ccc;
        }

        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-text,
            .hero-image {
                width: 100%;
            }

            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .navbar ul {
                flex-wrap: wrap;
                justify-content: center;
            }

            .cards {
                flex-direction: column;
            }

            .card {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>DOP-AS4</h1>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">Coffee Blog</a></li>
            <li><a href="#">Nearby Shops</a></li>
            <li><a href="#">About</a></li>
        </ul>
    </div>

    <div class="hero">
        <div class="hero-text">
            <h2>hello this is for DOP-as4 </h2>
            <p>
                Welcome to DOP-AS4, a simple blog for coffee lovers. 
                Here you can read about different coffee drinks, cafe tips,
                and discover nearby coffee shops to visit and enjoy.
            </p>
            <a href="#">Read More</a>
        </div>

        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=800&q=80" alt="Coffee">
        </div>
    </div>

    <div class="section">
        <h2>About This Blog</h2>
        <p>
            This blog is made for people who enjoy coffee and want to find nice coffee shops nearby.
            You can explore drink ideas, cafe recommendations, and simple coffee guides.
        </p>
    </div>

    <div class="section">
        <h2>Latest Blog Posts</h2>
        <div class="cards">
            <div class="card">
                <h3>Best Coffee for Beginners</h3>
                <p>
                    If you are new to coffee, start with something light and sweet like a latte or cappuccino.
                </p>
            </div>

            <div class="card">
                <h3>3 Cozy Coffee Shops Nearby</h3>
                <p>
                    Discover small and relaxing coffee shops where you can enjoy drinks, snacks, and a quiet place.
                </p>
            </div>

            <div class="card">
                <h3>Why People Love Cafes</h3>
                <p>
                    Cafes are more than just places to buy coffee. They are places to relax, study, and meet friends.
                </p>
            </div>
        </div>
    </div>

    <div class="section">
        <h2>Nearby Coffee Shops</h2>
        <div class="cards">
            <div class="card">
                <h3>Sunrise Cafe</h3>
                <p>
                    A quiet cafe with soft music, fresh coffee, and tasty pastries. Great for relaxing in the morning.
                </p>
            </div>

            <div class="card">
                <h3>Moon Brew</h3>
                <p>
                    A modern coffee shop with strong espresso, iced coffee, and a stylish place to hang out.
                </p>
            </div>

            <div class="card">
                <h3>Daily Beans</h3>
                <p>
                    A friendly local cafe with affordable drinks and a comfortable space for students and workers.
                </p>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>DOP-AS4 it work yay</p>
    </div>

</body>
</html>