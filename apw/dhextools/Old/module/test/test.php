<!doctype html>
<head>

    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.5.1/jquery.min.js"></script>

    <script>
        $(document).ready(function (){
            $("#state").change(function() {
                // foo is the id of the other select box 
                if ($(this).val() == "I") {
                    $("#foo1").show();
					$("#foo").hide();
                }else if ($(this).val() == "R") {
                    $("#foo").show();
					$("#foo1").hide();
                } 
            });
        });
    </script>

</head>


<body>
    <p>
        <select id="state" name="state" style="width: 212px;">
            <option value="I">ISSUED</option>
			<option value="R">RECEIPT</option>
        </select>
    </p>

 <div id="foo" style="display:none;">
        <? include"../Entry_Receipt.php" ?>
   </div>
    <div id="foo1" style="display:none;">
        <? include"../Entry_Issued.php" ?>
   </div>

</body>