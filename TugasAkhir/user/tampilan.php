<?php // index.php 
include 'connect.php'; 

// Ambil data destinasi dari database 
$sql = "SELECT * FROM wisata"; 
$result = $mysqli->query($sql); 
$destinations = []; 

if ($result->num_rows > 0) { 
    while($row = $result->fetch_assoc()) { 
        $destinations[] = $row; 
        } 
    } 
?> 
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Wisata Alam Jawa Timur</title> 
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> 
</head> 
<body> 
    <!-- Header --> 
     <header> 
        <div class="container"> 
            <div class="header-content"> 
                <div class="logo"> 
                    <i class="fas fa-mountain"></i> 
                    <span>Wisata Alam</span> 
                </div> 
                <nav> 
                    <ul> 
                        <li><a href="#"><i class="fas fa-home"></i> Beranda</a></li> 
                        <li><a href="#destinations"><i class="fas fa-map-marked-alt"></i> Destinasi</a></li> 
                        <li><a href="#"><i class="fas fa-info-circle"></i> Tentang</a></li> 
                        <li><a href="#"><i class="fas fa-envelope"></i> Kontak</a></li> 
                    </ul> 
                </nav> 
            </div> 
        </div> 
    </header> 
    
    <!-- Hero Section --> 
     <section class="hero"> 
        <div class="container"> 
            <h1>Jelajahi Keindahan Alam Jawa Timur</h1> 
            <p>Temukan destinasi wisata alam terbaik dengan pemandangan menakjubkan, udara segar, dan pengalaman tak terlupakan.</p> 
            <a href="#destinations" class="btn">Jelajahi Sekarang</a> 
        </div> 
    </section> 
    
    <!-- Destinations Section --> 
     <section class="destinations" id="destinations"> 
        <div class="container"> 
            <h2 class="section-title">Destinasi Wisata Populer</h2> 
            <div class="destination-grid" id="destinationGrid"> 
                <?php if (count($destinations) > 0): ?> 
                    <?php foreach ($destinations as $destination): ?> 
                        <div class="destination-card"> 
                            <img src="<?php echo '/' . htmlspecialchars($destination['dokumentasi']); ?>" 
                            alt="<?php echo htmlspecialchars($destination['nama_wisata']); ?>" 
                            class="destination-img"> 
                            <div class="destination-info"> 
                                <h3><?php echo htmlspecialchars($destination['nama_wisata']); ?></h3> 
                                <p><?php echo substr(htmlspecialchars($destination['deskripsi']), 0, 120); ?>...</p> 
                                <div class="destination-schedule"> 
                                    <i class="far fa-clock"></i> 
                                    <span><?php echo htmlspecialchars($destination['jadwal']); ?></span> 
                                </div> 
                                <a href="detailwisata.php?id=<?php echo $destination['id_wisata']; ?>" 
                                class="btn-detail"> 
                                <i class="fas fa-eye"></i> Lihat Detail 
                            </a> 
                        </div> 
                    </div> 
                    <?php endforeach; ?> 
                    <?php else: ?> 
                        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #666;"> 
                            <i class="fas fa-exclamation-circle" style="font-size: 3rem; margin-bottom: 1rem;"></i> 
                            <p>Tidak ada destinasi wisata yang tersedia.</p> 
                        </div> 
                        <?php endif; ?> 
                    </div> 
                </div> 
            </section> 
            
            <!-- Footer --> 
             <footer> 
                <div class="container"> 
                    <div class="footer-content"> 
                        <div class="footer-section"> 
                            <h3>Tentang Kami</h3> 
                            <p>Kami adalah platform yang menghubungkan Anda dengan keindahan alam Jawa Timur. Temukan destinasi wisata terbaik dengan informasi lengkap dan pemesanan yang mudah.</p> 
                        </div> 
                        <div class="footer-section"> 
                            <h3>Link Cepat</h3> 
                            <ul> 
                                <li><a href="#"><i class="fas fa-home"></i> Beranda</a></li> 
                                <li><a href="#destinations"><i class="fas fa-map-marked-alt"></i> Destinasi</a></li> 
                                <li><a href="#"><i class="fas fa-info-circle"></i> Tentang Kami</a></li> 
                                <li><a href="#"><i class="fas fa-shield-alt"></i> Kebijakan Privasi</a></li> 
                            </ul> 
                        </div> 
                        <div class="footer-section"> 
                            <h3>Kontak</h3> 
                            <p><i class="fas fa-map-marker-alt"></i> Jl. Wisata Alam No. 123, Jawa Timur</p> 
                            <p><i class="fas fa-phone"></i> +62 21 1234 5678</p> 
                            <p><i class="fas fa-envelope"></i> info@wisataalam.com</p> 
                        </div> 
                    </div> 
                    <div class="footer-bottom"> 
                        <p>&copy; 2025 Wisata Alam Jawa Timur. All rights reserved.</p> 
                    </div> 
                </div> 
            </footer> 
            
            <!-- Detail Modal --> 
             <div class="modal" id="destinationModal"> 
                <div class="modal-content"> 
                    <div class="modal-header"> 
                        <h2 id="modalTitle">Nama Destinasi</h2> 
                        <span class="close-modal" id="closeModal">&times;</span> 
                    </div> 
                    <div class="modal-body"> 
                        <img src="" alt="Destinasi" class="modal-img" id="modalImg"> 
                        <div class="modal-details"> 
                            <div> 
                                <h3>Deskripsi</h3> 
                                <p id="modalDescription">Deskripsi destinasi akan dimuat di sini.</p> 
                                <div class="comments-section"> 
                                    <h3>Komentar & Ulasan</h3> 
                                    <div class="comment-form"> 
                                        <h4>Tambah Komentar</h4> 
                                        <form id="commentForm" action="add_comment.php" method="POST"> 
                                            <input type="hidden" name="destination_id" id="commentDestinationId"> 
                                            <div class="form-group"> 
                                                <label for="commentName">Nama</label> 
                                                <input type="text" id="commentName" name="name" class="form-control" required> 
                                            </div> 
                                            <div class="form-group"> 
                                                <label for="commentText">Komentar</label> 
                                                <textarea id="commentText" name="comment" class="form-control" required></textarea> 
                                            </div>
                                            <div class="form-group"> 
                                                <label for="commentRating">Rating</label> 
                                                <select id="commentRating" name="rating" class="form-control" required> 
                                                    <option value="">Pilih Rating</option> 
                                                    <option value="5">★★★★★ (Sangat Baik)</option> 
                                                    <option value="4">★★★★ (Baik)</option> 
                                                    <option value="3">★★★ (Cukup)</option> 
                                                    <option value="2">★★ (Kurang)</option> 
                                                    <option value="1">★ (Buruk)</option> 
                                                </select> 
                                            </div> 
                                            <button type="submit" class="btn">Kirim Komentar</button> 
                                        </form> 
                                    </div> 
                                    <div class="comments-list" id="commentsList"> 
                                        
                                    <!-- Komentar akan dimuat di sini --> 
                                    </div> 
                                </div> 
                            </div> 
                            <div> 
                                <div class="booking-section"> 
                                    <h3>Pesan Tiket</h3> 
                                    <div class="booking-form"> 
                                        <form id="bookingForm" action="book_ticket.php" method="POST"> 
                                            <input type="hidden" name="destination_id" id="bookingDestinationId"> 
                                            <div class="form-group"> 
                                                <label for="bookingDate">Tanggal Kunjungan</label> 
                                                <input type="date" id="bookingDate" name="visit_date" class="form-control" required> 
                                            </div> 
                                            <div class="form-group"> 
                                                <label for="bookingTickets">Jumlah Tiket</label> 
                                                <input type="number" id="bookingTickets" name="ticket_count" class="form-control" min="1" value="1" required> 
                                            </div> 
                                            <div class="form-group"> 
                                                <label for="bookingName">Nama Lengkap</label> 
                                                <input type="text" id="bookingName" name="full_name" class="form-control" required> 
                                            </div> 
                                            <div class="form-group"> 
                                                <label for="bookingPhone">Nomor Telepon</label> 
                                                <input type="tel" id="bookingPhone" name="phone" class="form-control" required> 
                                            </div> 
                                            <button type="submit" class="btn">Pesan Sekarang</button> 
                                        </form> 
                                    </div> 
                                </div> 
                            </div> 
                        </div> 
                    </div> 
                </div> 
            </div> 
            <script> 
            
            // Fungsi untuk membuka modal detail destinasi 
            function openDestinationModal(destinationId) { 
                // Mengambil data destinasi via AJAX 
                fetch('get_destination.php?id=' + destinationId) 
                .then(response => response.json()) 
                .then(destination => { 
                    document.getElementById('modalTitle').textContent = destination.name; 
                    document.getElementById('modalDescription').textContent = destination.description; 
                    document.getElementById('modalImg').src = destination.image_url; 
                    
                    // Set nilai hidden input untuk form 
                    document.getElementById('commentDestinationId').value = destinationId; 
                    document.getElementById('bookingDestinationId').value = destinationId; 
                    
                    // Memuat komentar 
                    loadComments(destinationId); 
                    
                    // Tampilkan modal 
                    document.getElementById('destinationModal').style.display = 'block'; 
                    document.body.style.overflow = 'hidden'; 
                    }) 
                    .catch(error => console.error('Error:', error)); 
                    } 
                    
                    // Fungsi untuk memuat komentar via AJAX 
                    function loadComments(destinationId) { 
                        fetch('get_comments.php?destination_id=' + destinationId) 
                        .then(response => response.json()) 
                        .then(comments => { const commentsList = document.getElementById('commentsList'); 
                            commentsList.innerHTML = '';

                            if (comments.length === 0) { 
                                commentsList.innerHTML = '<p style="text-align: center; color: #666; padding: 2rem;">Belum ada komentar untuk destinasi ini.</p>'; 
                                return; 
                            } 
                            
                            comments.forEach(comment => { 
                                const commentElement = document.createElement('div'); 
                                commentElement.className = 'comment'; 
                                
                                // Buat bintang rating 
                                let stars = ''; 
                                for (let i = 1; i <= 5; i++) { 
                                    if (i <= comment.rating) { 
                                        stars += '★'; 
                                        } else { 
                                            stars += '☆'; 
                                            } 
                                            
                                            } commentElement.innerHTML = 
                                            <div class="comment-header">
                                                <span class="comment-author">${comment.author}</span>
                                                <span class="comment-date">${comment.created_at}</span> 
                                            </div> 
                                            <div style="color: #ffc107; margin-bottom: 0.5rem;">${stars}</div> 
                                            <div class="comment-text">${comment.comment}</div> 
                                            ; 
                                            commentsList.appendChild(commentElement); 
                                            }); 
                                            }) 
                                            .catch(error => console.error('Error:', error)); 
                                            } 
                                            
                                            // Event listener untuk menutup modal 
                                        document.getElementById('closeModal').addEventListener('click', function() { 
                                            document.getElementById('destinationModal').style.display = 'none'; 
                                            document.body.style.overflow = 'auto'; 
                                            }); 
                                            
                                            // Event listener untuk form komentar 
                                        document.getElementById('commentForm').addEventListener('submit', function(e) { 
                                            // Form akan dikirim secara normal ke add_comment.php 
                                            // Setelah submit, komentar akan dimuat ulang 
                                            setTimeout(() => { 
                                                const destinationId = document.getElementById('commentDestinationId').value; 
                                                loadComments(destinationId); 
                                                }, 
                                                1000); 
                                                }); 
                                                
                                                // Event listener untuk form pemesanan 
                                            document.getElementById('bookingForm').addEventListener('submit', function(e) { 
                                                // Form akan dikirim secara normal ke book_ticket.php 
                                                }); 
                                                
                                                // Tutup modal ketika mengklik di luar konten modal 
                                                window.addEventListener('click', function(e) { 
                                                    const modal = document.getElementById('destinationModal'); 
                                                    if (e.target === modal) { modal.style.display = 'none'; 
                                                    document.body.style.overflow = 'auto'; 
                                                    } 
                                                    }); 
                                                    
                                                    // Inisialisasi halaman 
                                                document.addEventListener('DOMContentLoaded', function() { 
                                                    
                                                    // Set tanggal minimum untuk pemesanan (hari ini) 
                                                const today = new Date().toISOString().split('T')[0]; 
                                                document.getElementById('bookingDate').min = today; 
                                                }); 
                                                </script> 
                                            </body> 
                                        </html> 
                                    <?php $mysqli->close(); 
                                ?>