<?php
function getCountryData(string $country): array
{
    $url = "https://restcountries.com/v3.1/name/" . urlencode($country);

    $response = @file_get_contents($url);

    if (!$response) {
        return [null, "Nenhum país encontrado"];
    }

    $data = json_decode($response, true);

    if (isset($data[0])) {
        return [$data[0], null];
    } else {
        return [null, "Nenhum país encontrado com esse nome."];
    }
}
