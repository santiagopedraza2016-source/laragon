<?php
	$rep=opendir('.');
	$noDir = false;
	while ($file = readdir($rep)){
		if($file != '..' && $file !='.' && $file !=''){ 
    $rep = opendir('.');
    $noDir = false;
    $no_listar = true;

    while ($file = readdir($rep)) {

        if ($file != '..' && $file != '.' && $file != '') {

            if (is_dir($file)) {

                if ($file == 'css') { $no_listar = false; }
                if ($file == 'font') { $no_listar = false; }
                if ($file == 'img') { $no_listar = false; }

                if ($no_listar) {

                    $noDir = true;

                    print("<div class='dir'><img src='img/carpeta.png'>&nbsp;&nbsp;");
                    print("<a href='$file/'>$file</a>");
                    print("<br>");
                }

                $no_listar = true;
            }
        }
    }

		}
	}
	print("</div>");
	if ($noDir == false) {
		print("<div class='dir'>-&nbsp; NO Existen Directorios &nbsp;-</div>");
	}
	closedir($rep);
	clearstatcache();
?>