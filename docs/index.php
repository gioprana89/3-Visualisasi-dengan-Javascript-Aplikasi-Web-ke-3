<html>



<style>
.slidecontainer {
  width: 20%;
}

.slider {
  -webkit-appearance: none;
  width: 100%;
  height: 15px;
  border-radius: 5px;
  background: #d3d3d3;
  outline: none;
  opacity: 0.7;
  -webkit-transition: .2s;
  transition: opacity .2s;
}

.slider:hover {
  opacity: 1;
}

.slider::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 25px;
  height: 25px;
  border-radius: 50%;
  background: #04AA6D;
  cursor: pointer;
}

.slider::-moz-range-thumb {
  width: 25px;
  height: 25px;
  border-radius: 50%;
  background: #04AA6D;
  cursor: pointer;
}
</style>




<script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
  
  



<style>






a:link {
  text-decoration: none;
}

a:visited {
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
}

a:active {
  text-decoration: underline;
}

</style>


</style>














<center>
    <table width = "1200px" border = "0">
        <tr>
            <td>
    
    
               <center> 
        <img src = "../gambar/ugi_gif.gif" width = "300px"></img>
               </center>
    
    
    
    
    
    
    
    
    
    <p style="text-align:justify">
    
        <font style="color:orange; text-align: justify; font-family: 'Comic Sans MS', 'Chalkboard SE', 'Comic Neue', sans-serif;">
                <font size = 4>
        
         
                <center>
        
          
               Halo &#128513;. . . .Saya Prana Ugiana Gio, Founder Software Statistika <a href = "https://statcal.com/" target = "_blank">statcal</a>. Salam kenal &#128519; . . . 
    
               <br><br>
    
    
               <a href = "https://statcal.com/" target = "_blank"><font color = "red">STATCAL</font></a> | <a href = "https://github.com/gioprana89" target = "_blank"><font color = "red">GITHUB</font></a> | <a href = "https://statkomat.com/" target = "_blank"><font color = "red">STATKOMAT</font></a> 
        
    
               | <a href = "https://share-your-shiny-app.id/" target = "_blank"><font color = "red">SHINY</font></a> 
    
               | <a href = "https://indcomp-stats.id/" target = "_blank"><font color = "red">INDCOMP</font></a> 
    
               | <a href = "https://www.youtube.com/@STATKOMAT" target = "_blank"><font color = "red">YOUTUBE</font></a> 
    
    
               | <a href = "https://pranaugi-belajar-pemrograman.com/" target = "_blank"><font color = "red">PROGRAMMING</font></a> 
    
    
               | <a href = "https://figshare.com/authors/prana_ugiana_gio/17826386" target = "_blank"><font color = "red">FIGSHARE</font></a> 
    
    
               <br><br>
    
               <b><font color = "blue">Email:</font> <font color = "orange">statkomat2019@gmail.com</font></b>
    
    
    
        </center>
        
                </font>
        </font>
        </p>	
        
        
    
    
    
        <p style="text-align:justify">
    
            <font style="color:blue; text-align: justify; font-family: 'Comic Sans MS', 'Chalkboard SE', 'Comic Neue', sans-serif;">
                    <font size = 4>
        

                    Website ini menyajikan fitur untuk membuat grafik batang. Selamat mencoba &#128512; &#128512;


                           </font>
            </font>
        </p>
    
    
    
    
    
    
    
    
    
    
    
    
    
            </td>
    
    
            </tr>
    </table>
    </center>
    
    
    
    
<br>    
<br><br>











<script src="https://bossanova.uk/jspreadsheet/v4/jexcel.js"></script>
<link rel="stylesheet" href="https://bossanova.uk/jspreadsheet/v4/jexcel.css" type="text/css" />



  
  
 
<script src="https://jsuites.net/v4/jsuites.js"></script>
<link rel="stylesheet" href="https://jsuites.net/v4/jsuites.css" type="text/css" />
































<br>



    
<p style="text-align:justify">
    
    <font style="color:red; text-align: justify; font-family: 'Comic Sans MS', 'Chalkboard SE', 'Comic Neue', sans-serif;">
            <font size = 6>
    
     
            <center>

            Visualisasi Data dengan Javascript

</center>
</font>
</font>
</p>


    
<center>
    <div id="cetak_grafik"> </div>
	</center>



  <br>




<center>

<table border = "0" width = "1800px">
  <tr>
    <td width = "200px">



 
    <div id="spreadsheet"></div>

<br><br>

<div id="spreadsheet2"></div>
 
<br><br>

<div id="spreadsheet3"></div>
 

    </td>




    <td width = "1600px">




    <h3>Lebar Grafik</h3>

<div class="slidecontainer">
  <input type="range" min="1" max="2000" value="500" class="slider" id="myRange">
  <p>Value: <span id="demo"></span></p>
</div>





<br><br>



<h3>Tinggi Grafik</h3>

<div class="slidecontainer">
  <input type="range" min="1" max="2000" value="400" class="slider" id="myRange2">
  <p>Value: <span id="demo2"></span></p>
</div>



    </td>





</tr>
</table>



</center>

































<br>
<br>


<br>
<br>










<script>
var data = [
    [21],
    [1],
];
 
jspreadsheet(document.getElementById('spreadsheet'), {
    data:data,
    columns: [
        //{
            //type: 'text',
           // title:'Car',
         //   width:90
       // },

        {
            type: 'numeric',
            title:'Frekuensi',
          //  mask:'$ #.##,00',
            width:80,
            //decimal:','
        },

     ]
});
</script>



























<script>
var data2 = [
    ['Merek A'],
    ['Merek B'],
];
 
jspreadsheet(document.getElementById('spreadsheet2'), {
    data:data2,
    columns: [
        //{
            //type: 'text',
           // title:'Car',
         //   width:90
       // },

        {
            type: 'text',
            title:'Label',
          //  mask:'$ #.##,00',
            width:80,
            //decimal:','
        },

     ]
});
</script>







<script>
var warna_grafik = [
    ['red'],
    ['pink'],
];
 
jspreadsheet(document.getElementById('spreadsheet3'), {
    data:warna_grafik,
    columns: [
        //{
            //type: 'text',
           // title:'Car',
         //   width:90
       // },

        {
            type: 'text',
            title:'Warna',
          //  mask:'$ #.##,00',
            width:80,
            //decimal:','
        },

     ]
});
</script>












<form action="#" method="post" id="jenismakanan" name="jenismakanan">






<br><br>


<input type="button" value="Click!" onclick="fungsi_kirim_data()"/>
  


</form>







































































<script src="https://cdn.plot.ly/plotly-2.29.1.min.js" charset="utf-8"></script>
<script src="plotly-2.29.1.min.js" charset="utf-8"></script>





























        
<script>
    

    function fungsi_kirim_data(){


      















const var_angka = [];


for (let i = 0; i < data.length; i++) {
  var_angka[i] = data[i][0];
}


//console.log(var_angka);



































const var_label = [];


for (let i = 0; i < data2.length; i++) {
  var_label[i] = data2[i][0];
}


//console.log(var_label);











const var_warna = [];


for (let i = 0; i < warna_grafik.length; i++) {
  var_warna[i] = warna_grafik[i][0];
}


//console.log(var_warna);































var slider = document.getElementById("myRange");
var output = document.getElementById("demo");
output.innerHTML = slider.value;

var kirim_nilai_slider = slider.value;

slider.oninput = function() {
  output.innerHTML = this.value;
}



console.log(kirim_nilai_slider);













var slider2 = document.getElementById("myRange2");
var output2 = document.getElementById("demo2");
output2.innerHTML = slider2.value;

var kirim_nilai_slider2 = slider2.value;

slider2.oninput = function() {
  output2.innerHTML = this.value;
}



console.log(kirim_nilai_slider2);



























     


    
      $.post('cetak_grafik.php', {var_label:var_label, var_angka:var_angka, kirim_nilai_slider:kirim_nilai_slider, var_warna:var_warna, kirim_nilai_slider2:kirim_nilai_slider2}, 
  
  function(data)
  {
    
      
    $('#cetak_grafik').html(data);
    
    
  });
    
  
    
  }
        
        </script>
        
























</html>