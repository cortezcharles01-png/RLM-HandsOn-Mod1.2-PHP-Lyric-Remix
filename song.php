<?php

$song = "Die With A Smile";
$author = "Bruno Mars and Lady gaga";
$genre = "Romance";

$verseCount = 2;
$repeatChorus = 2;
$totalSections = $verseCount + $repeatChorus + 5; 
$chorusIndex = "1"; 
$chorusIndex += 1; 
$chorusText = "Chorus replay count: ";
$chorusText .= $repeatChorus * 2; 
$nouns = ["world", "party", "time", "dream", "words", "love", "night"];
$verbs = ["wake", "follow", "love", "hold", "die"];
$adjectives = ["last", "lost", "next"];
$intro = ["(Ooh, ooh)"];

$verse1 = [
"I, I just woke up from a " . $nouns[3],
"Where you and I had to say goodbye",
"And I don't know what it all means",
"But since I survived, I realized"
];

$preChorus1 = [
"Wherever you go, that's where I'll " . $verbs[1],
"Nobody's promised tomorrow",
"So I'ma " . $verbs[2] . " you every " . $nouns[6] . " like it's the " . $adjectives[0] . " " . $nouns[6],
"Like it's the " . $adjectives[0] . " " . $nouns[6]
];

$chorus = [
"If the " . $nouns[0] . " was ending",
"I'd wanna be " . $adjectives[2] . " to you",
"If the " . $nouns[1] . " was over",
"And our " . $nouns[2] . " on Earth was through",
"I'd wanna " . $verbs[3] . " you just for a while",
"And " . $verbs[4] . " with a smile",
"If the " . $nouns[0] . " was ending",
"I'd wanna be " . $adjectives[2] . " to you"
];

$postChorus = ["(Ooh, ooh)"];

$verse2 = [
"Ooh, " . $adjectives[1] . ", " . $adjectives[1] . " in the " . $nouns[4] . " that we scream",
"I don't even wanna do this anymore",
"'Cause you already know what you mean to me",
"And our " . $nouns[5] . "'s the only war worth fighting for"
];

$preChorus2 = [
"Wherever you go, that's where I'll " . $verbs[1],
"Nobody's promised tomorrow",
"So I'ma " . $verbs[2] . " you every " . $nouns[6] . " like it's the " . $adjectives[0] . " " . $nouns[6],
"Like it's the " . $adjectives[0] . " " . $nouns[6]
];

$bridge = [
"Right " . $adjectives[2] . " to you",
"" . $adjectives[2] . " to you",
"Right " . $adjectives[2] . " to you",
"Oh-oh"
];

$outro = [
"(Ooh, ooh)",
"I'd wanna be " . $adjectives[2] . " to you"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP Lyric Remix Die With A Smile</title>
<style>
body {
font-family: Arial, sans-serif;
background: url('https://images.genius.com/abe185baf2b9fd84ebb5d493ffe715b3.1000x1000x1.png');
background-size:cover;
padding: 20px;
}

.song-box {
background: #ffffff;
padding: 20px;
width: 700px;
margin: auto;
border-radius: 10px;
box-shadow: 0 0 10px rgba(0,0,0,.1);
}

h1 {
text-align: center;
}

.section-title {
margin-top: 20px;
font-weight: bold;
color: #b33a3a;
}

.verse, .prechorus, .chorus, .bridge, .outro, .postchorus {
margin-left: 15px;
}

p {
margin: 5px 0;
}
</style>
</head>
<body>

<div class="song-box">

<?php echo "<h1>$song</h1>"; ?>
<?php echo "<h2>by $author</h2>"; ?>
<?php echo "<p><em>Mood: $genre</em></p>"; ?>
<?php echo "<p><strong>Total Sections:</strong> $totalSections</p>"; ?>
<?php echo "<p><strong>$chorusText</strong></p>"; ?>


<p class="section-title">Intro</p>
<div class="verse">
<?php echo "<p>$intro[0]</p>"; ?>
</div>

<p class="section-title">Verse 1</p>
<div class="verse">
<?php echo "<p>$verse1[0]</p>"; ?>
<?php echo "<p>$verse1[1]</p>"; ?>
<?php echo "<p>$verse1[2]</p>"; ?>
<?php echo "<p>$verse1[3]</p>"; ?>
</div>

<p class="section-title">Pre-Chorus</p>
<div class="prechorus">
<?php echo "<p>$preChorus1[0]</p>"; ?>
<?php echo "<p>$preChorus1[1]</p>"; ?>
<?php echo "<p>$preChorus1[2]</p>"; ?>
<?php echo "<p>$preChorus1[3]</p>"; ?>
</div>

<p class="section-title">Chorus (Repeated <?php echo $repeatChorus; ?> times)</p>
<div class="chorus">
<?php
for($i=0;$i<$repeatChorus;$i++){
echo "<p>$chorus[0]</p>";
echo "<p>$chorus[1]</p>";
echo "<p>$chorus[2]</p>";
echo "<p>$chorus[3]</p>";
echo "<p>$chorus[4]</p>";
echo "<p>$chorus[5]</p>";
echo "<p>$chorus[6]</p>";
echo "<p>$chorus[7]</p>";
echo "<br>";
}
?>
</div>
<p class="section-title">Post-Chorus</p>
<div class="postchorus">
<?php echo "<p>$postChorus[0]</p>"; ?>
</div>

<p class="section-title">Verse 2</p>
<div class="verse">
<?php echo "<p>$verse2[0]</p>"; ?>
<?php echo "<p>$verse2[1]</p>"; ?>
<?php echo "<p>$verse2[2]</p>"; ?>
<?php echo "<p>$verse2[3]</p>"; ?>
</div>

<p class="section-title">Pre-Chorus</p>
<div class="prechorus">
<?php echo "<p>$preChorus2[0]</p>"; ?>
<?php echo "<p>$preChorus2[1]</p>"; ?>
<?php echo "<p>$preChorus2[2]</p>"; ?>
<?php echo "<p>$preChorus2[3]</p>"; ?>
</div>

<p class="section-title">Bridge</p>
<div class="bridge">
<?php echo "<p>$bridge[0]</p>"; ?>
<?php echo "<p>$bridge[1]</p>"; ?>
<?php echo "<p>$bridge[2]</p>"; ?>
<?php echo "<p>$bridge[3]</p>"; ?>
</div>

<p class="section-title">Final Chorus</p>
<div class="chorus">
<?php echo "<p>$chorus[0]</p>"; ?>
<?php echo "<p>$chorus[1]</p>"; ?>
<?php echo "<p>$chorus[2]</p>"; ?>
<?php echo "<p>$chorus[3]</p>"; ?>
<?php echo "<p>$chorus[4]</p>"; ?>
<?php echo "<p>$chorus[5]</p>"; ?>
<?php echo "<p>$chorus[6]</p>"; ?>
<?php echo "<p>$chorus[7]</p>"; ?>
</div>

<p class="section-title">Outro</p>
<div class="outro">
<?php echo "<p>$outro[0]</p>"; ?>
<?php echo "<p>$outro[1]</p>"; ?>
</div>
<hr>

<footer>Created by: Charles Cortez</footer>
</div>
</body>
</html>