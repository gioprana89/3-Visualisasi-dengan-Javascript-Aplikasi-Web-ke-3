

<?php



	
if(isset($_POST["var_label"]) |  isset($_POST["var_angka"])  |  isset($_POST["kirim_nilai_slider"]) |  isset($_POST["var_warna"]) |  isset($_POST["kirim_nilai_slider2"])   )
{
	
  $var_label = $_POST["var_label"];
	$var_angka = $_POST["var_angka"];
  $kirim_nilai_slider = $_POST["kirim_nilai_slider"];
  $var_warna = $_POST["var_warna"];
  $kirim_nilai_slider2 = $_POST["kirim_nilai_slider2"];

  


}



?>







<script>

var var_angka = <?php echo json_encode($var_angka); ?>;

var var_angka = var_angka.map(Number);



var var_label = <?php echo json_encode($var_label); ?>;

var var_warna = <?php echo json_encode($var_warna); ?>;






var value = 0

var_angka = var_angka.filter(item => item !== value)




var label = ''

var_label = var_label.filter(item => item !== label)



//var warna = ''

//var_warna = var_warna.filter(item => item !== warna)




var kirim_nilai_slider = <?php echo json_encode($kirim_nilai_slider); ?>;

console.log(kirim_nilai_slider)


var kirim_nilai_slider2 = <?php echo json_encode($kirim_nilai_slider2); ?>;








//console.log(var_angka)

//console.log(var_angka_tanpa0)

//console.log(var_label)

</script>









<center>
    <div id="myDiv3" ></div>
    </center>
    






<script>
    
    var xValue2 = var_label;
    
    var yValue2 = var_angka;

    var label_warna = var_warna;

    //var ukuran_grafik_width = ;

      //var ukuran_grafik_height = ;
    
    var trace2 = {
      x: xValue2,
      y: yValue2,
      type: 'bar',
      text: yValue2.map(String),
      textposition: 'auto',
      hoverinfo: 'none',
      marker: {
        color: label_warna,
        opacity: 0.6,
        line: {
          color: 'rgb(8,48,107)',
          width: 1.5
        }
      }
    };
    
    var data3 = [trace2];
    
    var layout2 = {
      title: '',
      barmode: 'stack',
      autosize: false,
  width: kirim_nilai_slider,
  height: kirim_nilai_slider2
    };
    
    Plotly.newPlot('myDiv3', data3, layout2);
    
          
        
        </script>