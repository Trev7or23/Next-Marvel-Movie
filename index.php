<?php

declare(strict_types=1);

const API_URL = 'https://whenisthenextmcufilm.com/api';


// Con file_get_contents Principalmente para el metodo GET
function get_data(string $url): array
{
  $result = file_get_contents($url);
  $data = json_decode($result, true);
  return $data;
}
// Con CURL 
/*
$ch = curl_init(API_URL);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);

$data = json_decode($result, true);
print_r($data);
*/

//print_r($data);
$data = get_data(API_URL);

?>

<style>
  /* Contenedor centrado */
  body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f6f7fb;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    color: #222;
    padding: 1rem;
  }

  /* Tarjeta pequeña para la peli */
  .card {
    width: 100%;
    max-width: 420px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(16, 24, 40, 0.06);
    overflow: hidden;
    transition: transform .18s ease, box-shadow .18s ease;
    text-align: center;
  }

  .card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 50px rgba(16, 24, 40, 0.09);
  }

  /* Imagen responsiva */
  .card img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: cover;
  }

  /* Contenido (h1 + p) */
  .card .content {
    padding: 1rem 1.25rem 1.25rem;
  }

  .card h1 {
    margin: 0 0 .45rem;
    font-size: 1.4rem;
    line-height: 1.15;
    font-weight: 700;
    color: #0f1724;
  }

  .card p {
    margin: 0;
    color: #465058;
    font-size: 0.95rem;
    line-height: 1.5;
  }

  /* Ajustes móviles */
  @media (max-width:420px) {
    .card {
      border-radius: 10px;
    }

    .card h1 {
      font-size: 1.15rem;
    }
  }
</style>

<div class="card">

  <img src=<?= $data['poster_url']; ?>></img>
  <div class="content">
    <h1>Siguiente Peli de Marvel:
      <?= $data['title']; ?>
    </h1>
    <p>
      <?= $data['overview']; ?>
    </p>
  </div>

</div>
