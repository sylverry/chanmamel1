<?php
$server = ".\SQLExpress";
$database = "DBIDSys";
$user = "sa";
$password = "r8a6a3g9";
$connection = odbc_connect("Driver={ODBC Driver 17 for SQL Server};Server=$server;Database=$database;", $user, $password);
$sql = "select * from tblinfo";
$rs = odbc_exec($connection,$sql);

?>
<div class="card">
    <div class="card-header">
        Employees
    </div>
    <div class="card-body">
      <div class="row justify-content-end mb-3">
            <div class="col-auto">
                <select id="filterSite"  class="form-control form-control-sm w-auto">
                </select>
            </div>
            <div class="col-auto pl-0">
              <button type="button" data-toggle="modal" data-target="#modal_adds" class="btn btn-sm btn-primary float-right">Add Employee</button>
            </div>
            <div class="col-auto pl-0">
              <button type="button" class="btn btn-sm btn-primary float-right" onclick="multiPrint()">Print</button>
            </div>
            <div class="col-auto pl-0">
              <button type="button" data-toggle="modal" data-target="#modal_sign" class="btn btn-sm btn-primary float-right">Sign</button>
            </div>
      </div>
        <div class="table-responsive">
            <table id="mtb" class="table table-hover w-100">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>FName</th>
                        <th>MName</th>
                        <th>LName</th>
                        <th>Position</th>
                        <th>Company Name</th>
                        <th>Site Name</th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>
    </div>
</div>
<img id="backimg" src="pages/chanmamels/CHANS2.jpg" style="display: none;">
<div id="modal_loads" class="modal fade" id="myModal">
  <form id="form_update">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Information</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        Modal body..
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-prev">Prev</button>
        <button type="button" class="btn btn-primary btn-next">Next</button>
        <button type="submit" class="btn btn-primary">Update</button>
        <button type="button" class="btn btn-info">Print</button>
        <button type="button" class="btn btn-delete btn-danger">Delete</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
  </form>
</div>
<div id="modal_sign" class="modal fade" id="myModal">
  <form id="form_sign">
    <input type="hidden" name="action" value="updatesign">
    <input type="hidden" name="Site" value="Pulilan">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Update Signature</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <input type="text" name="sign" class="form-control" placeholder="Signature">
      </div>
      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Update</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
  </form>
</div>
<div id="modal_adds" class="modal fade">
  <form id="form_add" enctype="multipart/form-data">
    <input type="hidden" name="action" value="addemployee">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Information</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <div class="row">
          <div class="col-auto">
            <img id="preview" class="img-thumbnail mb-2" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" alt="addImg" style="width: 200px;" ><br>
            <input type="file" name="fileToUpload" id="imgToUpload" class="btn btn-sm btn-secondary" value="Browse" style="width: 200px;" accept="image/*" onchange="previewImage(event,'preview')">
          </div>
          <div class="col">
            <img id="preview2" class="img-thumbnail mb-2" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" alt="addImg2" style="width: 200px;" ><br>
            <input type="file" name="fileToUpload2" id="imgToUpload2" class="btn btn-sm btn-secondary" value="Browse" style="width: 200px;" accept="image/*" onchange="previewImage(event,'preview2')">
          </div>
        </div>
        
        <hr>
      <div class="row">
        <div class="col-sm-6">
            <div class="form-group row">
                <label class="col-form-label col-sm-4">First Name</label>
                <div class="col-sm-8">
                    <input type="text" placeholder="Firstname" name="Fname" class="form-control" oninput="this.value = this.value.toUpperCase();"  required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-form-label col-sm-4">Middle Name</label>
                <div class="col-sm-8">
                    <input type="text" placeholder="Middle Name" name="Mname" oninput="this.value = this.value.toUpperCase();" class="form-control">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-form-label col-sm-4">Last Name</label>
                <div class="col-sm-8">
                    <input type="text" placeholder="Last Name" name="Lname" oninput="this.value = this.value.toUpperCase();" class="form-control" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-form-label col-sm-4">Position</label>
                <div class="col-sm-8">
                    <input type="text" placeholder="Position" name="Position" oninput="this.value = this.value.toUpperCase();" class="form-control" required>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group row">
                <label class="col-form-label col-sm-4">Address</label>
                <div class="col-sm-8">
                  <textarea class="form-control" name="Adrs" placeholder="Address"></textarea>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-form-label col-sm-4">Contact No.</label>
                <div class="col-sm-8">
                  <input type="text" class="form-control" name="Contact" placeholder="Contact">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-form-label col-sm-4">Site</label>
                <div class="col-sm-8">
                  <select class="form-control" name="Site">
                    <option value="Pulilan">Pulilan</option>
                    <option value="Balagtas">Balagtas</option>
                  </select>
                </div>
            </div>
        </div>
        </div>
        <hr>
        <div class="row">
          <div class="col-sm-6">
              <div class="form-group row">
                  <label class="col-form-label col-sm-4">Company Name</label>
                  <div class="col-sm-8">
                      <input type="text" placeholder="Company Name" name="CoName" oninput="this.value = this.value.toUpperCase();" class="form-control" required>
                  </div>
              </div>
              <div class="form-group row">
                  <label class="col-form-label col-sm-4">Date Hired</label>
                  <div class="col-sm-8">
                      <input type="date" class="form-control" name="Hired" required>
                  </div>
              </div>
              <div class="form-group row">
                  <label class="col-form-label col-sm-4">Date End</label>
                  <div class="col-sm-8">
                      <input type="date" class="form-control" name="Ends">
                  </div>
              </div>
              <div class="form-group row">
                  <label class="col-form-label col-sm-4">Contact Name</label>
                  <div class="col-sm-8">
                      <input type="text" class="form-control" name="ContactName" oninput="this.value = this.value.toUpperCase();" placeholder="Contact Name">
                  </div>
              </div>
              <div class="form-group row">
                  <label class="col-form-label col-sm-4">Date Encoded</label>
                  <div class="col-sm-8">
                      <input type="date" class="form-control" name="DteCreated">
                  </div>
              </div>
          </div>
          <div class="col-sm-6">
              <div class="form-group row">
                  <label class="col-form-label col-sm-4">SSS</label>
                  <div class="col-sm-8">
                      <input type="text" placeholder="SSS" name="SSS" class="form-control">
                  </div>
              </div>
              <div class="form-group row">
                  <label class="col-form-label col-sm-4">Pagibig</label>
                  <div class="col-sm-8">
                      <input type="text" placeholder="Pagibig" name="Pagibig" class="form-control">
                  </div>
              </div>
              <div class="form-group row">
                  <label class="col-form-label col-sm-4">Philhealth</label>
                  <div class="col-sm-8">
                      <input type="text" placeholder="Philhealth" name="Philhealth" class="form-control">
                  </div>
              </div>
              <div class="form-group row">
                  <label class="col-form-label col-sm-4">TIN</label>
                  <div class="col-sm-8">
                      <input type="text" placeholder="TIN" name="TIN" class="form-control">
                  </div>
              </div>
          </div>
        </div>
      </div>
      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Add</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
  </form>
  <form id="formupdatepic" enctype="multipart/form-data"></form>
  <form id="formupdatesig" enctype="multipart/form-data"></form>
</div>
<script>
$(document).ready(function(){
    var Toast = Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3000
    });
    mtb = $('#mtb').DataTable({
      pageLength: 50,
      ajax: {
        url: 'pages/chanmamels/queries.php',
        type: 'POST',
        data: function(d){
          d.action = 'getpulilan',
          d.Site = 'Pulilan'
        }
      },
      columns: [
        { data: 'IDNo'},
        { data: 'Fname'},
        { data: 'Mname'},
        { data: 'Lname'},
        { data: 'Position'},
        { data: 'CoName'},
        { data: 'Site'},
      ], order: [
        [ 0, 'desc' ]
      ],initComplete: function () {
        this.api()
            .columns(6)
            .every(function () {
                let column = this;
 
                // Create select element
                //let select = document.createElement('select');
                let select = document.getElementById('filterSite');
                select.add(new Option(''));
                //column.footer().replaceChildren(select);
 
                // Apply listener for user change in value
                select.addEventListener('change', function () {
                    column
                        .search(select.value, {exact: true})
                        .draw();
                });
 
                // Add list of options
                column
                    .data()
                    .unique()
                    .sort()
                    .each(function (d, j) {
                        select.add(new Option(d));
                    });
            });
    },columnDefs : [
      {
        targets: 0,
        className: 'text-nowrap',
        data: 'INDo',
        render: function (data, type, row, meta){
          return '<input type="checkbox" name="multiPrint" data="'+data+'" site="'+row.Site+'" id="Check'+data+'"> <span class="text-primary" role="button" onclick="loadinf('+row.IDNo+',\''+row.Site+'\')">'+ data +'</span>';
        }
      }
    ]
    });
    //loadinf(mtb.row(this).data().IDNo,mtb.row(this).data().Site);
    $('#form_sign').submit(function(e){
      e.preventDefault();
      $.post('pages/chanmamels/queries.php',$(this).serialize(),function(d){
        Toasts(d.alert,d.msg);
        $('#modal_sign').modal('toggle');
      },'json');
    });
    $('#modal_sign').on('shown.bs.modal',function(){
      $.post('pages/chanmamels/queries.php',{ 'action': 'getsign','Site': 'Pulilan' },function(d){
        $('#form_sign [name=sign]').val(d.sign);
      },'json');
    });
    $('#mtb tbody').on('click', 'tr', function(){
      loadinf(mtb.row(this).data().IDNo,mtb.row(this).data().Site);
    });
    $('#modal_loads .btn-prev').click(function(){
      const curr = parseInt($('#form_update [name=prevID]').val());
      if(curr==0){
        Toasts('info','No previous record');
      } else{
        loadinf(curr,$('#form_update [name=Site]').val());
      }
    });
    $('#modal_loads .btn-next').click(function(){
      const curr = parseInt($('#form_update [name=nextID]').val());
      if(curr==0){
        Toasts('info','No next record');
      } else{
        loadinf(curr,$('#form_update [name=Site]').val());
      }
    });
    /* $('#modal_loads .btn-info').click(function(){
      const data = new FormData(document.getElementById('form_update'));
      const value = Object.fromEntries(data.entries());
      const site = value.Site=='Pulilan' ? '107 NATIONAL RD., POBLACION, PULILAN, BULACAN' : '2ND FLR.GPL.BLDG, BOROL 1ST, BALAGTAS BULACAN';
      convertImageToBase64(document.getElementById('backimg')).then(base64Image => {
        const fromImg = $('#form_update .img-thumbnail.img1');
        const fromImg2 = $('#form_update .img-thumbnail.img2');
        //rotateBase64Image(fromImg[0].src,-90).then(rt => {
          var docDefinition = {
          pageSize: {width: 350, height: 283.46},
          pageOrientation: 'landscape',
          pageMargins: [10,10,0,0],
          content: [
            {
              image: base64Image,
              width: 329.544, height: 251.784
            },
            {
              table: {
                widths: [128],
                body: [
                  [
                    {text: 'NAME:',fontSize: 6, color: 'blue',border: [true,true,true,false],margin: [0,0,0,-5]},
                  ],
                  [
                    {
                      text: value.Fname + ' ' + getInitials(value.Mname) + ' ' +value.Lname,
                      alignment: 'center',
                      fontSize: 8,
                      bold: true,
                      border: [true,false,true,true],
                      margin: [-5,0,0,0],
                      borderColor: 'black'}
                  ],
                  [
                    {text: 'POSITION:',fontSize: 6, color: 'blue',border: [1,1,1,0],margin: [0,0,0,-5]},
                  ],
                  [
                    {text: value.Position, alignment: 'center',fontSize: 8, bold: true,border: [1,0,1,1],margin: [-5,0,0,0]},
                  ],
                  [
                    {
                      image: fromImg2[0].src,
                      width: 128, height: 25
                    }
                  ]
                ]
              }, absolutePosition: { x: 22, y: 168 },
              //layout: 'noBorders',
              //,absolutePosition: { x: 22, y: 226 }, width: 127,height: 25
            },
            {
              image: fromImg[0].src,
              width: 74.4,
              height: 74,
              absolutePosition: { x: 54, y: 80 }
            },
            {
              table: {
                widths: [68],
                body: [
                  [
                    {text: 'ID No.:' + value.IDNo.toString().padStart(6,'0'),fontSize: 7,bold: true,alignment: 'center'},
                  ]
                ]
              }, absolutePosition: { x: 52, y: 155 }, layout: 'noBorders'
            },
            {
              table: {
                widths: [137],
                body: [
                  [
                    {text: site,fontSize: 5.5,bold: true,alignment: 'center',border: [false,false,false,false]},
                  ]
                ]
              }, absolutePosition: { x: 18, y: 59 },// layout: 'noBorders'
            },
            {
              table: {
                widths: [140],
                body: [
                  [
                    {
                      text: [
                        {text: 'Company Name: ', fontSize: 8, bold: true},
                        {text: value.CoName, fontSize: 7},
                      ]
                    }
                  ],
                  [
                    {
                      text: [
                        {text: 'SSS: ', fontSize: 8, bold: true},
                        {text: value.SSS, fontSize: 7},
                      ]
                    }
                  ],
                  [
                    {
                      text: [
                        {text: 'Pagibig: ', fontSize: 8, bold: true},
                        {text: value.Pagibig, fontSize: 7},
                      ]
                    }
                  ],
                  [
                    {
                      text: [
                        {text: 'Philhealth: ', fontSize: 8, bold: true},
                        {text: value.Philhealth, fontSize: 7},
                      ]
                    }
                  ],
                  [
                    {
                      text: [
                        {text: 'TIN: ', fontSize: 8, bold: true},
                        {text: value.TIN, fontSize: 7},
                      ]
                    }
                  ],
                  [
                    {
                      text: [
                        {text: 'Date Hired: ', fontSize: 8, bold: true},
                        {text: value.Hired, fontSize: 7}
                      ]
                    }
                  ],
                  [
                    {
                      text: [
                        {text: 'ID Expiration: ', fontSize: 8, bold: true},
                        {text: value.Ends, fontSize: 7}
                      ]
                    }
                  ],
                  [
                      {text: ' ', fontSize: 5,border: [false,true,false,true]},
                  ],
                  [
                    {
                      text: [
                        {text: 'IN CASE OF EMERGENCY PLEASE NOTIFY', fontSize: 6.5,color: 'blue',alignment:'center', bold: true},
                      ]
                    }
                  ],
                  [
                    {
                      text: [
                        {text: 'Contact Name: ', fontSize: 8, bold: true},
                        {text: value.ContactName, fontSize: 7},
                      ]
                    }
                  ],
                  [
                    {
                      text: [
                        {text: 'Contact No.: ', fontSize: 8, bold: true},
                        {text: value.Contact, fontSize: 7},
                      ]
                    }
                  ],
                  [
                    {
                      text: [
                        {text: 'Address: ', fontSize: 8, bold: true},
                        {text: value.Adrs, fontSize: 7},
                      ]
                    }
                  ],
                  [
                      {text: 'This card is non-transferable and must be surrendered upon separation from this agency.', fontSize: 7,bold: true,border: [false,true,false,false]},
                  ],
                  [
                      {text: '', alignment: 'center', fontSize: 7,bold: true,border: [false,false,false,false]},
                  ],
                  [
                      {text: value.Sign, alignment: 'center', fontSize: 7,bold: true,border: [false,false,false,false]},
                  ],
                  [
                      {text: 'AUTHORIZED SIGNATORY', alignment: 'center', fontSize: 7,bold: true,border: [false,true,false,false]},
                  ],
                ]
              }, absolutePosition: { x: 183, y: 18 }
            },

          ],
          styles: {
            centers: {
              alignment: 'justify',
              fontSize: 8,
              color: 'black',
              bold: true,
            },
            rotatedImage: {
              alignment: 'center',
              margin: [0, 20, 0, 20]
            }
          }
        }
        const pdfDocGenerator = pdfMake.createPdf(docDefinition);
        pdfDocGenerator.getBase64((data) => {
          printJS({printable: data, type: 'pdf', base64: true})
        });
      }).catch(error => {
          console.error('Error converting image to base64:', error);
      });
      
    }); */
    $('#modal_loads .btn-info').click(function(){
      const dataValues = [];
      const checksign = $('#form_update [name=signatory]').is(':checked') ? 1 : 0;
      // Push an array containing ID and Site so the result is nested
      dataValues.push([$('#form_update [name=IDNo]').val(),$('#form_update [name=Site]').val()]);
      urlEncoded = encodeURIComponent(JSON.stringify(dataValues));
      printJS({printable: 'chan/pages/chanmamels/print.php?action=actMulti&data='+urlEncoded+'&sign='+checksign, type: 'pdf',showModal: true});
    });
    $('#modal_loads .btn-delete').click(function(){
      Swal.fire({
        title: "Are you sure you want to delete selected?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes"
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('pages/chanmamels/queries.php',{
            'action': 'delete',
            'Site': $('#form_update [name=Site]').val(),
            'id': $('#form_update [name=IDNo]').val()
          },function(d){
            $('#modal_loads').modal('toggle');
            Toasts(d.alert,d.msg);
            mtb.ajax.reload();
          },'json');
        }
      });
    });
    $('#form_add').submit(function(e){
      e.preventDefault();
      var fileInput = $('#imgToUpload');
      if (!fileInput.val()) {
          alert('Please select a file before submitting.');
          e.preventDefault(); // Prevent the form from submitting
      } else {
        Swal.fire({
          title: "Are you sure?",
          text: "You won't be able to revert this!",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Yes"
        }).then((result) => {
          if (result.isConfirmed) {
            var formData = new FormData($('#form_add')[0]);
            $.ajax({
              url: 'pages/chanmamels/queries.php',
              type: 'POST',
              data: formData,
              dataType: 'json',
              contentType: false,
              processData: false,
              success: function(d) {
                $('#form_add').trigger('reset');
                $('#modal_adds').modal('toggle');
                Toasts(d.alert,d.msg);
                $('#preview').src = 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';
                mtb.ajax.reload();
              },
              error: function(jqXHR, textStatus, errorThrown) {
                //console.error('Error:', textStatus, errorThrown);
                alert('Image upload failed!');
              }
            });
          }
        });
      }
      
    });
    $('#form_update').submit(function(e){
      e.preventDefault();
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes"
      }).then((result) => {
        if (result.isConfirmed) {
          $.post('pages/chanmamels/queries.php',$(this).serialize(),function(d){
            Toasts(d.alert,d.msg);
            $('#modal_loads').modal('toggle');
            mtb.ajax.reload();
          },'json');
        }
      });
    });
    $('#formupdatepic').submit(function(e){
      e.preventDefault();
      var formData = new FormData($('#formupdatepic')[0]);
      $.ajax({
        url: 'pages/chanmamels/queries.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        contentType: false,
        processData: false,
        success: function(d) {
          Toasts(d.alert,d.msg);
        },
        error: function(jqXHR, textStatus, errorThrown) {
          //console.error('Error:', textStatus, errorThrown);
          alert('Image upload failed!');
        }
      });
    });
    $('#formupdatesig').submit(function(e){
      e.preventDefault();
      var formData = new FormData($('#formupdatesig')[0]);
      $.ajax({
        url: 'pages/chanmamels/queries.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        contentType: false,
        processData: false,
        success: function(d) {
          Toasts(d.alert,d.msg);
        },
        error: function(jqXHR, textStatus, errorThrown) {
          //console.error('Error:', textStatus, errorThrown);
          alert('Image upload failed!');
        }
      });
    });
});
function trigger_update(id){
  document.getElementById(id).click();
}
function multiPrint(){
    const checkboxes = document.querySelectorAll('input[name="multiPrint"]:checked');
    const dataValues = [];
    // Loop through each checkbox
    checkboxes.forEach(checkbox => {
          dataValues.push([checkbox.getAttribute('data'),checkbox.getAttribute('site')]);
    });
    urlEncoded = encodeURIComponent(JSON.stringify(dataValues));
    printJS({printable: 'chan/pages/chanmamels/print.php?action=actMulti&data='+urlEncoded, type: 'pdf',showModal: true})
}
function fn_updatepic(e,id,file){
  var fileInput = $('#'+file);
  if (!fileInput.val()) {
      
  } else {
    Swal.fire({
      title: "Are you sure?",
      text: "You are about to update the picture. The previous image will be deleted and be replace with the new selected picture.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes"
    }).then((result) => {
      if (result.isConfirmed) {
        previewImage(e,id);
        $('#form'+file).submit();
      }
    });
  }
}
function previewImageOLD(event) {
    var reader = new FileReader();
    reader.onload = function(){
      var output = document.getElementById('preview');
      /* rotateBase64Image(reader.result,90).then(rt => {
        document.getElementById('preview2').src = rt;
      }); */
      output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
function previewImage(event,id) {
    var reader = new FileReader();
    reader.onload = function() {
        var output = document.getElementById(id);
        var img = new Image();
        img.onload = function() {
            // Create a canvas to resize the image
            var canvas = document.createElement('canvas');
            var ctx = canvas.getContext('2d');
            canvas.width = 200;
            canvas.height = 200;

            // Calculate the scaling factor to fit the image into 200x200
            var scale = Math.min(canvas.width / img.width, canvas.height / img.height);
            var scaledWidth = img.width * scale;
            var scaledHeight = img.height * scale;

            // Clear the canvas and draw the scaled image
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, (canvas.width - scaledWidth) / 2, (canvas.height - scaledHeight) / 2, scaledWidth, scaledHeight);

            // Set the preview image source to the canvas data URL
            output.src = canvas.toDataURL('image/png');
        };
        img.src = reader.result;
        
    };
    reader.readAsDataURL(event.target.files[0]);
}
function getInitials(str) {
    // Check if the string is blank
    if (!str.trim()) {
        return '';
    }

    // Split the string by spaces and filter out any empty strings
    const words = str.trim().split(/\s+/);
    
    // Check if the string contains more than one word
    if (words.length > 1) {
        // Map each word to its first letter and join them with a dot
        return words.map(word => word[0].toUpperCase()).join('.') + '.';
    }
    
    // If it's a single word, return the first letter followed by a dot
    return words[0][0].toUpperCase() + '.';
}
function rotateBase64Image(base64Image, degrees) {
    return new Promise((resolve, reject) => {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        const img = new Image();
        
        img.onload = function() {
            // Set canvas dimensions to accommodate the rotated image
            canvas.width = img.height;
            canvas.height = img.width;
            
            // Translate and rotate the canvas context
            ctx.translate(canvas.width / 2, canvas.height / 2);
            ctx.rotate(degrees * Math.PI / 180);
            
            // Draw the image onto the canvas
            ctx.drawImage(img, -img.width / 2, -img.height / 2);
            
            // Convert the canvas to a base64 string
            const rotatedBase64Image = canvas.toDataURL('image/png');
            resolve(rotatedBase64Image);
        };
        
        img.src = base64Image;
    });
}
function convertImageToBase64(imgElement) {
    return new Promise((resolve, reject) => {
        const canvas = document.createElement('canvas');
        canvas.width = imgElement.width;
        canvas.height = imgElement.height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(imgElement, 0, 0);
        const dataURL = canvas.toDataURL('image/png');
        resolve(dataURL);
    });
}
function Toasts(alert,msg){
  Swal.fire({
  title: msg,
  icon: alert
});
}
function loadinf(i,s){
    $('#modal_loads').modal();
    $('#modal_loads .modal-body').html('<div class="text-center"><div class="spinner-border" role="status"><span class="sr-only">Loading...</span></div><p>Loading...</p></div>');
    $('#modal_loads .modal-body').load('pages/chanmamels/loadinf.php', { id: i,site: s });
}
</script>
