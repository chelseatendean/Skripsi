<?php
function hitungASW($pdo)
{
    $stmt = $pdo->query("SELECT * FROM pegawai");
    $pegawai = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->query("SELECT * FROM kriteria");
    $kriteria = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $hasil = [];

    foreach ($pegawai as $p) {
        $score = 0;
        foreach ($kriteria as $k) {
            $stmt = $pdo->prepare("SELECT nilai FROM penilaian WHERE pegawai_id=? AND kriteria_id=?");
            $stmt->execute([$p['id'], $k['id']]);
            $nilai = $stmt->fetchColumn() ?? 0;
            $score += $nilai * $k['bobot'];
        }
        $hasil[] = [
            'nama' => $p['nama'],
            'nip' => $p['nip'],
            'score' => $score
        ];
    }

    usort($hasil, function ($a, $b) {
        return $b['score'] <=> $a['score'];
    });

    return $hasil;
}
