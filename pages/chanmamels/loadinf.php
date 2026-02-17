<?php
$id = $_POST['id'];
$site = $_POST['site'];
$server = ".\SQLExpress";
$database = $site=='Pulilan' ? "DBIDSys" : "DBIDSys2";
$user = "sa";
$password = "r8a6a3g9";
$connection = odbc_connect("Driver={ODBC Driver 17 for SQL Server};Server=$server;Database=$database;", $user, $password);
$connection2 = odbc_connect("Driver={ODBC Driver 17 for SQL Server};Server=$server;Database=DBIDSys;", $user, $password);
$sql = "select sign from tblDefaults";
$rs = odbc_exec($connection2,$sql);
$sign = odbc_fetch_object($rs);
$sql = "select * from tblinfo where IDNo = '$id'";
$rs = odbc_exec($connection,$sql);
$row = odbc_fetch_object($rs);
/* $rs = $conn->query($sql);
$row = $rs->fetch_object(); */

// Get the previous ID (closest ID that is less than current ID)
$sql_prev = "select top 1 IDNo from tblinfo where IDNo < '$id' order by IDNo desc";
$rs_prev = odbc_exec($connection, $sql_prev);
$row_prev = odbc_fetch_object($rs_prev);
$prevID = $row_prev ? $row_prev->IDNo : null;

// Get the next ID (closest ID that is greater than current ID)
$sql_next = "select top 1 IDNo from tblinfo where IDNo > '$id' order by IDNo asc";
$rs_next = odbc_exec($connection, $sql_next);
$row_next = odbc_fetch_object($rs_next);
$nextID = $row_next ? $row_next->IDNo : null;
?>
<input type="hidden" name="action" value="update">
<input type="hidden" name="Site" value="<?php echo($site); ?>">
<input type="hidden" name="Sign" value="<?php echo($sign->sign); ?>">
<input type="hidden" name="IDNo" value="<?php echo($row->IDNo); ?>">
<div class="row">
    <div class="col-sm-6">
        <div class="form-group row">
            <label class="col-form-label col-sm-4">First Name</label>
            <div class="col-sm-8">
                <input type="text" placeholder="Firstname" name="Fname" class="form-control" value="<?php echo(utf8_encode($row->Fname)); ?>" required>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Middle Name</label>
            <div class="col-sm-8">
                <input type="text" placeholder="Middle Name" name="Mname" class="form-control" value="<?php echo(utf8_encode($row->Mname)); ?>">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Last Name</label>
            <div class="col-sm-8">
                <input type="text" placeholder="Last Name" name="Lname" class="form-control" value="<?php echo(utf8_encode($row->Lname)); ?>" required>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Position</label>
            <div class="col-sm-8">
                <input type="text" placeholder="Position" name="Position" class="form-control" value="<?php echo($row->Position); ?>" required>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Address</label>
            <div class="col-sm-8">
                <textarea class="form-control" name="Adrs"><?php echo($row->Adrs); ?></textarea>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Contact</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="Contact" placeholder="contact" value="<?php echo(utf8_encode($row->Contact)); ?>">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4"></label>
            <div class="col-sm-8">
                <input type="checkbox" name="signatory" value="1" checked> Include Chanmamel signatory
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="p-2">
            <label class="mb-0">ID: <?php echo($row->IDNo); ?></label>
            <div class="form-group row align-items-end">
                <div class="col-auto">
                    <div class="i-container">
                        <?php
                        if($row->img){
                            $source = imagecreatefromstring($row->img);
                            $rotate = imagerotate($source,90,0);
                            ob_start();
                            imagejpeg($rotate);
                            $imageData = base64_encode(ob_get_clean());
                        } else {
                            $imageData = "R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=";
                        }
                        if($row->img2){
                            $source = imagecreatefromstring($row->img2);
                            $rotate = imagerotate($source,90,0);
                            ob_start();
                            imagejpeg($rotate);
                            $imageData2 = base64_encode(ob_get_clean());
                        } else {
                            $imageData2 = "R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=";
                        }
                        ?>
                        <img id="loadpic" class="img-thumbnail img1" src="data:image/png;base64,<?php echo($imageData); ?>" style="width: 200px; height: 200px; object-fit: contain;" alt="photo">
                    </div>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-info" onclick="trigger_update('updatepic')">Update</button>
                    <input type="hidden" form="formupdatepic" name="action" value="updatepic">
                    <input type="hidden" form="formupdatepic" name="Site" value="<?php echo($site);?>">
                    <input type="hidden" form="formupdatepic" name="IDNo" value="<?php echo($id);?>">
                    <input id="updatepic" type="file" form="formupdatepic" name="updatepic" class="form-control w-auto" onchange="fn_updatepic(event,'loadpic','updatepic')" style="display: none;">
                </div>
            </div>
            
            <div class="form-group align-items-end row">
                <div class="col-auto">
                    <input type="hidden" form="formupdatesig" name="action" value="updatesig">
                    <input type="hidden" form="formupdatesig" name="Site" value="<?php echo($site);?>">
                    <input type="hidden" form="formupdatesig" name="IDNo" value="<?php echo($id);?>">
                    <img id="loadsig" class="img-thumbnail img2" src="data:image/png;base64,<?php echo($imageData2); ?>" style="width: 250px; height: 50px;" alt="photo">
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-sm btn-info" onclick="trigger_update('updatesig')">Update</button>
                    <input id="updatesig" type="file" form="formupdatesig" name="updatesig" class="form-control w-auto" onchange="fn_updatepic(event,'loadsig','updatesig')" style="display: none;">
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
More Information
<div class="row">
    <div class="col-sm-6">
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Company Name</label>
            <div class="col-sm-8">
                <input type="hidden" name="prevID" value="<?php echo($prevID ? $prevID : 0); ?>">
                <input type="hidden" name="nextID" value="<?php echo($nextID ? $nextID : 0); ?>">
                <input type="text" placeholder="Company Name" name="CoName" class="form-control" value="<?php echo($row->CoName); ?>" required>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Date Hired</label>
            <div class="col-sm-8">
                <input type="date" class="form-control" name="Hired" value="<?php echo($row->Hired); ?>" required>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Date End</label>
            <div class="col-sm-8">
                <input type="date" class="form-control" name="Ends" value="<?php echo($row->Ends); ?>">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Contact Name</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="ContactName" value="<?php echo(utf8_encode($row->ContactName)); ?>">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Date Encoded</label>
            <div class="col-sm-8">
                <input type="date" class="form-control" name="DteCreated" value="<?php echo($row->DteCreated); ?>">
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group row">
            <label class="col-form-label col-sm-4">SSS</label>
            <div class="col-sm-8">
                <input type="text" placeholder="SSS" name="SSS" class="form-control" value="<?php echo($row->SSS); ?>">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Pagibig</label>
            <div class="col-sm-8">
                <input type="text" placeholder="Pagibig" name="Pagibig" class="form-control" value="<?php echo($row->Pagibig); ?>">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">Philhealth</label>
            <div class="col-sm-8">
                <input type="text" placeholder="Philhealth" name="Philhealth" class="form-control" value="<?php echo($row->Philhealth); ?>">
            </div>
        </div>
        <div class="form-group row">
            <label class="col-form-label col-sm-4">TIN</label>
            <div class="col-sm-8">
                <input type="text" placeholder="TIN" name="TIN" class="form-control" value="<?php echo($row->TIN); ?>">
            </div>
        </div>
        <div class="form-group row">
            <label class="cp;-form-label col-sm-4">Site</label>
            <div class="col-sm-8">
                <input type="text" class="form-control" value="<?php echo($site); ?>" disabled>
            </div>
        </div>
    </div>
</div>
