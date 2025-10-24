window.onload = function() {
  document.getElementById("textbox").focus();
};

function formatDoc(sCmd, sValue) {
	document.execCommand(sCmd, false, sValue);
}