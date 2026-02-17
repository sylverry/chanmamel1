<?php
include('wrapwrap.php');
if($_GET['action']=='actMulti'){
  $connection = odbc_connect("Driver={ODBC Driver 17 for SQL Server};Server=.\SQLExpress;Database=DBIDSys;", 'sa', 'r8a6a3g9');
  $sql = "select * from tblDefaults";
  $rs = odbc_exec($connection,$sql);
  $sign = odbc_fetch_array($rs);

  $data = json_decode(urldecode($_GET['data']),true);
  $pdf = new PDF_MC_Table('L','mm',array(100,300));
  $pdf->SetAutoPageBreak(0);
  $sets = 0;
  $ix = 236;
  $img = 250.8;
  $cx = 237;
  foreach($data as $row){
    if($sets==2){
      $pdf->AddPage();
      $ix = 236;
      $img = 250.8;
      $sets = 0;
    } else if($sets==0){
      $pdf->AddPage();
    }
    $rows = gets($row[0],$row[1]);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('Arial', '', 9);
    $pdf->Image('P1.jpg',$ix,4,56);
    $ix-=58;
    $pdf->Image('P2.jpg',$ix,4,56);
    $ix-=58;

    $source = imagecreatefromstring($rows['img']);
    $rotate = imagerotate($source,90,0);
    ob_start();
    imagejpeg($rotate);
    $imageData = base64_encode(ob_get_clean());
    $pdf->Image('data:image/jpg;base64,'.$imageData,$img,28.6,26.3,26.5,'jpg');

    //$pdf->Image('data:image/jpg;base64,'.base64_encode($rows['img']),$img,29,26,26,'jpg');
    $img-=116;
    $cx = $sets == 1 ? $cx - 116: 237;
    $site = $row[1] == 'Pulilan' ? '107 NATIONAL RD., POBLACION, PULILAN, BULACAN' : '2ND FLR.GPL.BLDG, BOROL 1ST, BALAGTAS BULACAN';
    $pdf->SetFont('Arial', '', 5.5);
    $pdf->SetXY($cx,21);
    $pdf->Cell(54, 5, $site, 0, 1, 'C');
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetXY($cx,55);
    $pdf->Cell(54, 5, 'ID No.: '.$row[0], 0, 1, 'C');
    $cx = $sets == 1 ? $cx : 237;
    $l = $cx + 3;
    $pdf->SetXY($l,$pdf->GetY());
    $pdf->SetTextColor(0, 0, 255);
    $pdf->SetFillColor(255, 255, 255);
    $pdf->SetFont('Arial', '', 6);
    $pdf->SetStyle("pos","Arial","",7,"0,0,255");
    $pdf->SetStyle("t","Arial","B",8,"0,0,0");
    $py = $pdf->GetY();
    $pdf->SetXY($l,$pdf->GetY());
    $pdf->WriteTag(49,2.5,'<t>'.$rows['Fname'].' '.getInitials($rows['Mname']).' '.$rows['Lname'].'</t>',1,"C",0,"1,4,0.8,1");
    $gety = $pdf->GetY() + 0.8;
    $pdf->SetXY($l,$py);
    $pdf->WriteTag(49,4,'<pos>NAME</pos>',0,"",0,"1,0,0,0");
    $pdf->Ln(3);
    $py = $pdf->GetY();
    $pdf->SetXY($l,$gety);
    $pdf->WriteTag(49,2.5,'<t>'.$rows['Position'].'</t>',1,"C",0,"1,3.5,0.5,1");
    $img2 = $pdf->GetY() + 1;
    $pdf->SetXY($l,$gety);
    $pdf->WriteTag(49,4,'<pos>POSITION</pos>',0,"",0,"1,0,0,0");

    $source = imagecreatefromstring($rows['img2']);
    $rotate = imagerotate($source,90,0);
    ob_start();
    imagejpeg($rotate);
    $imageData = base64_encode(ob_get_clean());
    $pdf->Image('data:image/jpg;base64,'.$imageData,$l,$img2,49,10,'jpg');

    $p2 = $cx - 56.5;
    $pdf->SetXY($p2,6);
    $pdf->SetStyle("l","Arial","B",7,"0,0,0");
    $pdf->SetStyle("p","Arial","N",8,"0,0,0");
    $pdf->SetStyle("n","Arial","N",7,"0,0,0");
    $pdf->SetStyle("e","Arial","B",7,"0,0,255");
    $txt = '<l>COMPANY NAME: </l><p>'.$rows['CoName'].'</p>';
    $pdf->WriteTag(51.5,3,utf8_decode($txt),1,"",0,"1,1,1,1");
    $pdf->Ln(1);
    $pdf->SetXY($p2,$pdf->GetY());
    $txt = '<l>SSS: </l><p>'.$rows['SSS'].'</p>';
    $pdf->WriteTag(51.5,3,utf8_decode($txt),1,"",0,"1,1,1,1");
    $pdf->Ln(1);
    $pdf->SetXY($p2,$pdf->GetY());
    $txt = '<l>Pagibig: </l><p>'.$rows['Pagibig'].'</p>';
    $pdf->WriteTag(51.5,3,utf8_decode($txt),1,"",0,"1,1,1,1");
    $pdf->Ln(1);
    $pdf->SetXY($p2,$pdf->GetY());
    $txt = '<l>Philhealth: </l><p>'.$rows['Philhealth'].'</p>';
    $pdf->WriteTag(51.5,3,utf8_decode($txt),1,"",0,"1,1,1,1");
    $pdf->Ln(1);
    $pdf->SetXY($p2,$pdf->GetY());
    $txt = '<l>TIN: </l><p>'.$rows['TIN'].'</p>';
    $pdf->WriteTag(51.5,3,utf8_decode($txt),1,"",0,"1,1,1,1");
    $pdf->Ln(1);
    $pdf->SetXY($p2,$pdf->GetY());
    $txt = '<l>Date Hired: </l><p>'.$rows['Hired'].'</p>';
    $pdf->WriteTag(51.5,3,utf8_decode($txt),1,"",0,"1,1,1,1");
    if($rows['Ends']){
      $pdf->Ln(1);
      $pdf->SetXY($p2,$pdf->GetY());
      $txt = '<l>ID Expiration: </l><p>'.$rows['Ends'].'</p>';
      $pdf->WriteTag(51.5,3,utf8_decode($txt),1,"",0,"1,1,1,1");
    }
    $pdf->Ln(3);
    $pdf->SetXY($p2,$pdf->GetY());
    $txt = '<e>IN CASE OF EMERGENCY</e>';
    $pdf->WriteTag(51.5,3,$txt,1,"C",0,"1,1,1,1");
    $pdf->Ln(1);
    $pdf->SetXY($p2,$pdf->GetY());
    $txt = '<l>Contact Name: </l><p>'.$rows['ContactName'].'</p>';
    $pdf->WriteTag(51.5,3,$txt,1,"",0,"1,1,1,1");
    $pdf->Ln(1);
    $pdf->SetXY($p2,$pdf->GetY());
    $txt = '<l>Contact: </l><p>'.$rows['Contact'].'</p>';
    $pdf->WriteTag(51.5,3,utf8_decode($txt),1,"",0,"1,1,1,1");
    $pdf->Ln(1);
    $pdf->SetXY($p2,$pdf->GetY());
    $txt = '<l>Address: </l><p>'.$rows['Adrs'].'</p>';
    $pdf->WriteTag(51.5,3,$txt,1,"",0,"1,1,1,1");
    $pdf->Ln(2);
    $pdf->SetXY($p2,$pdf->GetY());
    $txt = '<n>This card is non-transferable and must be surrendered upon separation from this agency.</n>';
    $pdf->WriteTag(51.5,2,utf8_decode($txt),0,"",0,"1,1,1,1");
    //$pdf->Image('signs.jpg',$p2,70,20);
    $pdf->SetXY($p2,82);
    $pdf->Cell(51.5,4,$sign['sign'],0,2,'C',0);
    $pdf->Cell(51.5,4,'AUTHORIZED SIGNATORY','T',0,'C',0);
    $sets++;
  }
    
}
$pdf->Output();


function gets($id,$s){
  $server = ".\SQLExpress";
  $database = $s== 'Pulilan' ? "DBIDSys" : "DBIDSys2";
  $user = "sa";
  $password = "r8a6a3g9";
  $connection = odbc_connect("Driver={ODBC Driver 17 for SQL Server};Server=$server;Database=$database;", $user, $password);
  $sql = "select * from tblinfo where IDNo = '$id'";
  $rs = odbc_exec($connection,$sql);
  $row = odbc_fetch_array($rs);
  return $row;
}
function getInitials($str) {
  // Check if the string is blank
  if (trim($str) === '') {
      return '';
  }

  // Split the string by spaces and filter out any empty strings
  $words = preg_split('/\s+/', trim($str));

  // Check if the string contains more than one word
  if (count($words) > 1) {
      // Map each word to its first letter and join them with a dot
      $initials = array_map(function($word) {
          return strtoupper($word[0]);
      }, $words);
      return implode('.', $initials) . '.';
  }

  // If it's a single word, return the first letter followed by a dot
  return strtoupper($words[0][0]) . '.';
}
?>