<?php

date_default_timezone_set(date_default_timezone_get());
$today = date("Y-m-d");

$log = shell_exec(
  'git log --since="00:00" --pretty=format:"%H|%ad" --date=iso --numstat'
);

$lines = explode("\n", $log);

$commits = [];
$current = null;

foreach ($lines as $line) {
  if (strpos($line, '|') !== false) {
    if ($current) {
      $commits[] = $current;
    }
    [$hash, $date] = explode('|', $line);
    $current = [
      "time" => strtotime($date),
      "added" => 0,
      "removed" => 0
    ];
  } elseif (preg_match('/^\d+/', $line) && $current) {
    [$add, $rem] = explode("\t", $line);
    $current["added"] += (int)$add;
    $current["removed"] += (int)$rem;
  }
}

if ($current) {
  $commits[] = $current;
}

$commitCount = count($commits);
$totalLines = 0;
$lastCommitTime = null;
$score = 0;

foreach ($commits as $c) {
  $linesChanged = $c["added"] + $c["removed"];
  $totalLines += $linesChanged;

  $hour = (int)date("H", $c["time"]);

  $score += 2;

  if ($hour >= 23) $score -= 1;
  if ($linesChanged > 500) $score -= 2;

  if (!$lastCommitTime || $c["time"] > $lastCommitTime) {
    $lastCommitTime = $c["time"];
  }
}

$score = max(-10, min(10, $score));

if ($score >= 5) {
  $verdict = "🎄 NICE — Cookies earned 🍪🍪🍪";
} elseif ($score >= 0) {
  $verdict = "👀 WATCHING CLOSELY";
} else {
  $verdict = "🪨 COAL RISK";
}

echo json_encode([
  "date" => $today,
  "commits" => $commitCount,
  "lines" => $totalLines,
  "lastCommit" => $lastCommitTime ? date("H:i", $lastCommitTime) : "—",
  "verdict" => $verdict
]);
