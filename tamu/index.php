<?php
require_once 'template/header.php'; 
require_once '../config/database.php'; 

$result_kamar = $conn->query("SELECT * FROM tipe_kamar ORDER BY harga_per_malam ASC");

?>

<main class="container py-5">
    <div class="row">
        <div class="col-12 text-center mb-4">
            <h1 class="display-4">Selamat Datang di Hotel Kami</h1>
            <p class="lead">Silakan pilih tipe kamar yang Anda inginkan.</p>
        </div>
    </div>

    <div class="row g-4">
        <?php
        if ($result_kamar->num_rows > 0):
            while ($kamar = $result_kamar->fetch_assoc()):
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <?php if (!empty($kamar['foto'])): ?>
                            <img src="../assets/img/kamar/<?php echo htmlspecialchars($kamar['foto']); ?>" class="card-img-top"
                                alt="<?php echo htmlspecialchars($kamar['nama_tipe']); ?>"
                                style="height: 250px; object-fit: cover;">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x250" class="card-img-top" alt="Tidak ada foto">
                        <?php endif; ?>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($kamar['nama_tipe']); ?></h5>
                            <p class="card-text text-muted">
                                <?php echo nl2br(htmlspecialchars($kamar['deskripsi'])); ?>
                            </p>

                            <div class="mt-auto">
                                <h4 class="text-success mb-3"> 
                                    Rp <?php echo number_format($kamar['harga_per_malam'], 0, ',', '.'); ?>
                                    <small class="text-muted fs-6">/ malam</small>
                                </h4>
                                
                                <a href="reservasi.php?id_tipe=<?php echo $kamar['id']; ?>" class="btn btn-primary w-100">
                                    <i class="bi bi-calendar-check"></i> Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            endwhile;
        else:
            ?>
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Maaf, saat ini belum ada tipe kamar yang tersedia.
                </div>
            </div>
            <?php
        endif;
        
        $conn->close();
        ?>
    </div>
</main>
<?php
require_once 'template/footer.php'; 
?>