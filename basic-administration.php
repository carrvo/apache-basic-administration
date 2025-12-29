<!DOCTYPE html>
<html>
<head>
</head>
<body>
	<p>
<?php
$packages = 'sudo apt update && sudo apt upgrade -y';
$grub = 'sudo update-grub';
$release = 'sudo do-release-upgrade';
$reboot = 'sudo reboot --reboot';

function runCommand($cmd) {
	echo "<h4>$cmd</h4>";
	$output=null;
	$retval=null;
	$user = $_SERVER['PHP_AUTH_USER'];
	#$pass = $_SERVER['PHP_AUTH_PW'];
	error_log("[admin:info] running command `$cmd` for user `$user`");
	$cmd_ran = exec($cmd, $output, $retval);

	// Results
	if ($cmd_ran === false) {
	    error_log("[admin:info] $cmd failed to run");
	    exit(1);
	}
	if ($retval != 0) {
	    error_log("[admin:info] $cmd returned with status $retval");
	    echo "<p>Exit code: $retval</p>";
	    //exit($retval);
	}
	foreach ($output as $line) {
		echo "<p>";
		echo $line;
		echo "</p>";
	}
	#echo implode("\n", $output);
}

$user = $_SERVER['PHP_AUTH_USER'];
error_log("[admin:info] admin page accessed by user `$user`");
if (isset($_POST['packages']) && $_POST['packages']) {
	runCommand($packages);
}
if (isset($_POST['grub']) && $_POST['grub']) {
	runCommand($grub);
}
if (isset($_POST['release']) && $_POST['release']) {
	runCommand($release);
}
if (isset($_POST['reboot']) && $_POST['reboot']) {
	runCommand($reboot);
}
?>
	</p>
	<form action="#" method="post">
		<ul style="list-style-type: none; margin: 0; padding: 0">
			<li><input type="checkbox" id="packages" name="packages" /><label for="packages">packages</label></li>
			<li><input type="checkbox" id="grub" name="grub" /><label for="grub">grub</label></li>
			<li><input type="checkbox" id="release" name="release" /><label for="release">release</label></li>
			<li><input type="checkbox" id="reboot" name="reboot" /><label for="reboot">reboot</label></li>
		</ul>
		<button type="submit">run</button>
	</form>
</body>
</html>
