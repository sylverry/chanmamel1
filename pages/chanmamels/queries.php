<?php
$server = ".\SQLExpress";
$site = $_POST['Site'];
$database = $site== 'Pulilan' ? "DBIDSys" : "DBIDSys2";
$user = "sa";
$password = "r8a6a3g9";
$connection = odbc_connect("Driver={ODBC Driver 17 for SQL Server};Server=$server;Database=$database;", $user, $password);
$action = $_POST['action'];
$alert = $msg = "";
if($action=='update'){
    $fname = $_POST['Fname'];
    $mname = $_POST['Mname'];
    $lname = $_POST['Lname'];
    $position = $_POST['Position'];
    $adrs = $_POST['Adrs'];
    $contact = $_POST['Contact'];
    $contactname = $_POST['ContactName'];
    $coname = $_POST['CoName'];
    $hired = $_POST['Hired'];
    $ends = $_POST['Ends'];
    $dtecreated = $_POST['DteCreated'];
    $sss = $_POST['SSS'];
    $pagibig = $_POST['Pagibig'];
    $philhealth = $_POST['Philhealth'];
    $tin = $_POST['TIN'];
    $id = $_POST['IDNo'];
    $sql = "update tblinfo set Fname = '$fname', Mname = '$mname', Lname = '$lname', Position = '$position',Adrs = '$adrs',Contact = '$contact',CoName = '$coname',Hired = '$hired',Ends = '$ends',DteCreated = '$dtecreated',SSS = '$sss',Pagibig = '$pagibig',Philhealth = '$philhealth',TIN = '$tin',ContactName = '$contactname' where IDNo = '$id'";
    if(odbc_exec($connection,$sql)){
        $alert = "success";
        $msg = "Update Successful";
    } else {
        $alert = "error";
        $msg = odbc_errormsg();
    }
    echo json_encode(array(
        'alert' => $alert,
        'msg' => $msg
    ));
} else if($action=='getpulilan'){
    /* $sql = "select IDNo,Fname,Mname,Lname,Position,CoName from tblinfo order by IDNo desc";
    $rs = odbc_exec($connection,$sql);
    while($rw = odbc_fetch_array($rs)){
        $data[] = array_map('utf8_encode',$rw);
    }
    echo json_encode(array('data' => $data)); */
    //$sql = "select IDNo,Fname,Mname,Lname,Position,CoName from tblinfo";
    $sql = "select
    IDNo,
    Fname COLLATE SQL_Latin1_General_CP1_CI_AS as 'Fname',
    Mname COLLATE SQL_Latin1_General_CP1_CI_AS as 'Mname',
    Lname COLLATE SQL_Latin1_General_CP1_CI_AS as 'Lname',
    Position COLLATE SQL_Latin1_General_CP1_CI_AS as 'Position',
    CoName COLLATE SQL_Latin1_General_CP1_CI_AS as 'CoName',
    'Pulilan' as 'Site' from DBIDSys.dbo.tblInfo
    union
    select IDNo,Fname,Mname,Lname,Position,CoName,'Balagtas' as 'Site' from DBIDSys2.dbo.tblInfo";
    $rs = odbc_exec($connection,$sql);
    while($row = odbc_fetch_array($rs)){
        $data[] = array_map('utf8_encode',$row);
    }
    echo json_encode(array('data'=>$data));
} else if($action=='addemployee'){
    $imageData = file_get_contents($_FILES['fileToUpload']['tmp_name']);
    $source = imagecreatefromstring($imageData);
    $rotate = imagerotate($source,-90,0);
    ob_start();
    imagejpeg($rotate);
    $imageData = ob_get_clean();

    $imageData2 = file_get_contents($_FILES['fileToUpload2']['tmp_name']);
    $source = imagecreatefromstring($imageData2);
    $rotate = imagerotate($source,-90,0);
    ob_start();
    imagejpeg($rotate);
    $imageData2 = ob_get_clean();
    
    $fname = $_POST['Fname'];
    $mname = $_POST['Mname'];
    $lname = $_POST['Lname'];
    $position = $_POST['Position'];
    $adrs = $_POST['Adrs'];
    $contact = $_POST['Contact'];
    $contactname = $_POST['ContactName'];
    $coname = $_POST['CoName'];
    $hired = $_POST['Hired'];
    $ends = $_POST['Ends'];
    $dtecreated = $_POST['DteCreated'];
    $sss = $_POST['SSS'];
    $pagibig = $_POST['Pagibig'];
    $philhealth = $_POST['Philhealth'];
    $tin = $_POST['TIN'];
    
    $sql = "insert into tblinfo (Fname,Mname,Lname,Position,Adrs,Contact,CoName,ContactName,Hired,DteCreated,SSS,Pagibig,Philhealth,TIN,img,img2) values ('".$fname."','".$mname."','".$lname."','".$position."','".$adrs."','".$contact."','".$coname."','".$contactname."','".$hired."','".$dtecreated."','".$sss."','".$pagibig."','".$philhealth."','".$tin."',?,?)";
    
    $stmt = odbc_prepare($connection,$sql);
    $param = array($imageData,$imageData2);
    if(odbc_execute($stmt,$param)){
        $alert = "success";
        $msg = "Add Employee Successful";
    } else {
        $alert = "error";
        $msg = odbc_errormsg();
    }
    imagedestroy($source);
    imagedestroy($rotate);
    echo json_encode(array(
        'alert' => $alert,
        'msg' => $msg
    ));
} else if($action=='delete'){
    $id = $_POST['id'];
    $sql = "delete from tblinfo where IDNo = '$id'";
    if(odbc_exec($connection,$sql)){
        $alert = "success";
        $msg = "Delete Employee Successful";
    } else {
        $alert = "error";
        $msg = odbc_errormsg();
    }
    echo json_encode(array(
        'alert' => $alert,
        'msg' => $msg
    ));
} else if($action=='updatepic'){
    $imageData = file_get_contents($_FILES['updatepic']['tmp_name']);
    $source = imagecreatefromstring($imageData);
    $rotate = imagerotate($source,-90,0);
    ob_start();
    imagejpeg($rotate);
    $imageData = ob_get_clean();
    $id = $_POST['IDNo'];
    $sql = "update tblinfo set img = ? where IDNo = '$id'";
    $stmt = odbc_prepare($connection,$sql);
    $param = array($imageData);
    if(odbc_execute($stmt,$param)){
        $alert = "success";
        $msg = "Update Image Successful";
    } else {
        $alert = "error";
        $msg = odbc_errormsg();
    }
    imagedestroy($source);
    imagedestroy($rotate);
    echo json_encode(array(
        'alert' => $alert,
        'msg' => $msg
    ));
} else if($action=='updatesig'){
    $imageData = file_get_contents($_FILES['updatesig']['tmp_name']);
    $source = imagecreatefromstring($imageData);
    $rotate = imagerotate($source,-90,0);
    ob_start();
    imagejpeg($rotate);
    $imageData = ob_get_clean();
    $id = $_POST['IDNo'];
    $sql = "update tblinfo set img2 = ? where IDNo = '$id'";
    $stmt = odbc_prepare($connection,$sql);
    $param = array($imageData);
    if(odbc_execute($stmt,$param)){
        $alert = "success";
        $msg = "Update Image Successful";
    } else {
        $alert = "error";
        $msg = odbc_errormsg();
    }
    imagedestroy($source);
    imagedestroy($rotate);
    echo json_encode(array(
        'alert' => $alert,
        'msg' => $msg
    ));
} else if($action=='getsign'){
    $sql = "select sign from tblDefaults";
    $rs = odbc_exec($connection,$sql);
    $sign = odbc_fetch_object($rs);
    echo json_encode(array('sign' => $sign->sign));
} else if($action=='updatesign'){
    $sign = $_POST['sign'];
    $sql = "update tblDefaults set sign = '$sign' where id = 1";
    if(odbc_exec($connection,$sql)){
        $alert = 'success';
        $msg = "Update signatory is successful";
    } else {
        $alert = "error";
        $msg = odbc_errormsg();
    }
    echo json_encode(array('alert'=>$alert,'msg' =>$msg)); 
} else if($action=='actMulti'){
    $data = $_POST['data'];
    foreach($data as $row){
        $datas[] = gets($row[0],$row[1]);
    }
    echo json_encode($datas);
}
function gets($id,$s){
    $server = ".\SQLExpress";
    $database = $s== 'Pulilan' ? "DBIDSys" : "DBIDSys2";
    $user = "sa";
    $password = "r8a6a3g9";
    $connection = odbc_connect("Driver={ODBC Driver 17 for SQL Server};Server=$server;Database=$database;", $user, $password);
    $sql = "select Fname,Mname,Lname,Position from tblinfo where IDNo = '$id'";
    $rs = odbc_exec($connection,$sql);
    $row = odbc_fetch_array($rs);
    return array_map('utf8_encode',$row);
}
?>