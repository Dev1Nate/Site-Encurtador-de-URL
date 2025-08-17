<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <title>Encurtador De URL</title>
</head>

<body>
    <header class="p-3 text-bg-dark">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">


                <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
                    <img src="pngegg.png" alt="Logo" width="40" height="40" class="me-2">
                    <span class="fs-4">Encurtador de URL⛓️‍💥</span>
                </a>


                <button type="button" class="btn btn-warning">About</button>
            </div>
        </div>
    </header>

    <div class="main">
        
        <form method="post">
            <div class="text">
                <div class="resposta">
                    <?php
                        if(isset($_POST["url"])){
                            $url = $_POST["url"];
                            $python = "python";
                            $script = __DIR__ . "/scripts/shortener.exe";
                            $output = shell_exec("$script $url");
                            if(str_contains($output ,"Converter")){
                                echo "<p class='mt-3 text-white'>ERRO AO CONVERTER A URL</p>";
                                
                            }
                            else{
                                echo "<p class='mt-3 text-white'>Resultado: <a href='{$output}'>{$output}</a></p>";
                            }
                        }

                    ?>
                    
                </div>
                <div class="form-floating">
                    <textarea class="form-control" placeholder="Example: https://www.youtube.com"
                        id="floatingTextarea" name="url"></textarea> 
                    <label for="floatingTextarea">Coloque A URL Aqui</label>
                </div>
                <div class="button">
                    <button id="button" type="submit" class="btn btn-primary d-block mx-auto">Encurtar</button>
                </div>
                
            </div>
        </form>


    </div>
    

</body>

</html>