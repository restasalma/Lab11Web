<?php
$db = new Database();
$artikel = $db->getAllArtikel();
?>

<h2>Daftar Artikel</h2>

<p>
    <a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a>
</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Judul Artikel</th>
        <th>Isi Artikel</th>
        <th>Aksi</th>
    </tr>

    <?php if (count($artikel) > 0): ?>
        <?php $no = 1; ?>
        <?php foreach ($artikel as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['judul']); ?></td>
                <td><?= htmlspecialchars($row['isi']); ?></td>
                <td>
                   <a href="/lab10_php_oop/artikel/ubah?id=<?= $row['id']; ?>">
                    Ubah
                   </a>

                |

                   <a href="/lab10_php_oop/artikel/hapus?id=<?= $row['id']; ?>">
                    Hapus
                   </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">Belum ada artikel.</td>
        </tr>
    <?php endif; ?>
</table>
