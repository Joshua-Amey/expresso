<!doctype html>
<html>
<head>
<title>Expresso</title>
<meta name="description" content="" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" type="text/css" href="stylesheet.css" />
<link rel="icon" type="image/png" href="favicon.png">
</head>

<body>

<div id="toolBar">
<img class="intLink" title="Heading" onclick="formatDoc('formatblock','h1');" src="heading.svg" />
<img class="intLink" title="Bold" onclick="formatDoc('bold');" src="bold.svg" />
<img class="intLink" title="Italic" onclick="formatDoc('italic');" src="italic.svg" />
<img class="intLink" title="Underline" onclick="formatDoc('underline');" src="underline.svg" />
<img class="intLink" title="list" onclick="formatDoc('insertunorderedlist');" src="list.svg" />
</div>

<div id="textbox" contenteditable="true"></div>

<img id="logo" title="Expresso" src="logo.svg" />

</body>

<script src="script.js"></script>

</html>