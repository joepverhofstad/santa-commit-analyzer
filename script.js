document.getElementById("analyze").addEventListener("click", async () => {
  const res = await fetch("analyzer.php");
  const data = await res.json();

  document.getElementById("result").classList.remove("hidden");

  document.getElementById("date").textContent = data.date;
  document.getElementById("commits").textContent = data.commits;
  document.getElementById("lines").textContent = data.lines;
  document.getElementById("lastCommit").textContent = data.lastCommit;
  document.getElementById("verdict").textContent = data.verdict;
});
