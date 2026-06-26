<?php
$all_people = [
    [
        "name" => "Ahmed Ali",
        "job" => "Web Developer",
        "image" => "Ahmed.jpg",
        "linkedin" => "https://linkedin.com",
        "github" => "https://github.com"
    ],
    [
        "name" => "Sara Kamal",
        "job" => "UI/UX Designer",
        "image" => "sara.jpg",
        "linkedin" => "https://linkedin.com",
        "github" => "" 
    ]
];

$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$people = [];

if ($search_query !== '') {
    foreach ($all_people as $person) {
        if (stripos($person['name'], $search_query) !== false) {
            $people[] = $person;
        }
    }
} else {
    $people = $all_people;
}

function getFormattedDate() {
    return date("F j, Y");
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 01 - Profile Card Generator</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f1a;
            color: #e0e0e0;
            line-height: 1.6;
            min-height: 100vh;
        }
        .header {
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d);
            padding: 30px 20px;
            text-align: center;
            border-bottom: 3px solid #ce93d8;
        }
        .header .logo-row {
            display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 10px;
        }
        .header h1 { font-size: 1.8rem; color: #fff; margin-bottom: 5px; }
        .header h1 span { color: #ce93d8; }
        .header p { color: #aaa; font-size: 0.95rem; }

        .container { max-width: 1100px; margin: 0 auto; padding: 30px 20px; }

        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .stat-box {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 15px 30px;
            text-align: center;
        }
        .stat-box .number { font-size: 2rem; font-weight: 800; color: #ce93d8; }
        .stat-box .label { font-size: 0.85rem; color: #888; }

        .search-form {
            text-align: center;
            margin-bottom: 30px;
        }
        .search-form input[type="text"] {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #e0e0e0;
            padding: 12px 20px;
            border-radius: 30px;
            font-size: 1rem;
            width: 300px;
            outline: none;
            font-family: 'Inter', sans-serif;
        }
        .search-form input[type="text"]:focus { border-color: #ce93d8; }
        .search-form button, .search-form .reset-btn {
            background: #ce93d8;
            color: #1a1a2e;
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-left: 10px;
            text-decoration: none;
            display: inline-block;
            font-family: 'Inter', sans-serif;
        }
        .search-form button:hover { background: #e1bee7; }
        .search-form .reset-btn { background: #555; color: #fff; }
        .search-form .reset-btn:hover { background: #666; }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        
        .profile-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .profile-card img {
            width: 80px; height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid rgba(255,255,255,0.1);
        }
        .profile-card h3 { color: #fff; font-size: 1.2rem; margin-bottom: 5px; }
        .profile-card .job-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #ce93d8;
            background: rgba(206, 147, 216, 0.1);
            padding: 3px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 12px;
        }
        .social-links {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
        }
        .social-btn {
            color: #fff;
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .linkedin { background: #0077b5; }
        .github { background: #333; }

        .no-results {
            text-align: center;
            padding: 50px 20px;
            color: #aaa;
            font-size: 1.1rem;
        }

        .footer {
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid rgba(255,255,255,0.05);
            color: #555;
            font-size: 0.9rem;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="logo-row">
        <img src="https://alaqsa.edu.ps" alt="Al-Aqsa University" style="width:50px;height:50px;border-radius:10px;object-fit:contain;background:#fff;padding:3px;">
        <span style="color:#ccc;font-weight:600;">Al-Aqsa University</span>
    </div>
    <h1>Profile <span>Card Generator</span></h1>
    <p>Week 11 - Task 01: PHP Arrays, Functions & Loops</p>
</div>

<div class="container">

    <div class="stats">
        <div class="stat-box">
            <div class="number"><?php echo count($people); ?></div>
            <div class="label">Total Found</div>
        </div>
        <div class="stat-box">
            <div class="number" style="font-size: 1.2rem;"><?php echo getFormattedDate(); ?></div>
            <div class="label">Current Date</div>
        </div>
    </div>

    <form class="search-form" method="GET" action="">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo htmlspecialchars($search_query); ?>">
        <button type="submit">Search</button>
        <?php if ($search_query !== ''): ?>
            <a href="Assignment10.php" class="reset-btn">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (count($people) > 0): ?>
        <div class="cards-grid">
            <?php foreach ($people as $person): ?>
                <div class="profile-card">
                    <img src="<?php echo $person['image']; ?>" alt="<?php echo $person['name']; ?>">
                    <h3><?php echo $person['name']; ?></h3>
                    <span class="job-title"><?php echo $person['job']; ?></span>
                    
                    <div class="social-links">
                        <?php if (!empty($person['linkedin'])): ?>
                            <a href="<?php echo $person['linkedin']; ?>" target="_blank" class="social-btn linkedin">LinkedIn</a>
                        <?php endif; ?>
                        
                        <?php if (!empty($person['github'])): ?>
                            <a href="<?php echo $person['github']; ?>" target="_blank" class="social-btn github">GitHub</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-results">
            No people found matching "<strong><?php echo htmlspecialchars($search_query); ?></strong>".
        </div>
    <?php endif; ?>

</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>
