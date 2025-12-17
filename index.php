<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naughty or Nice Commit Analyzer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>🎅 Santa's Workshop Report</h1>
        <button id="analyze">Analyze Today</button>

        <div id="result" class="hidden">
            <p><strong>Date:</strong> <span id="date"></span></p>
            <p><strong>Commits:</strong> <span id="commits"></span></p>
            <p><strong>Lines changed:</strong> <span id="lines"></span></p>
            <p><strong>Last commit:</strong> <span id="lastCommit"></span></p>
            <h2 id="verdict"></h2>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>