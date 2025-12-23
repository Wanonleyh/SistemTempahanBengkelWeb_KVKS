<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Tempahan Makmal Komputer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-lg border-b-4 border-indigo-500">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-desktop text-3xl text-indigo-600"></i>
                    <h1 class="text-2xl font-bold text-gray-800">Sistem Tempahan Makmal Komputer</h1>
                </div>
                <button id="addBookingBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition duration-200 shadow-md">
                    <i class="fas fa-plus mr-2"></i>Tempahan Baru
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-6 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Selesai</p>
                        <p id="completedCount" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-full">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Menunggu</p>
                        <p id="pendingCount" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-play-circle text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Sedang Guna</p>
                        <p id="inProgressCount" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-indigo-500">
                <div class="flex items-center">
                    <div class="p-3 bg-indigo-100 rounded-full">
                        <i class="fas fa-calendar text-indigo-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-600">Jumlah</p>
                        <p id="totalCount" class="text-2xl font-bold text-gray-800">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" id="searchInput" placeholder="Cari nama pengguna atau makmal..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
                <select id="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="sedang_guna">Sedang Guna</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>
        </div>

        <!-- Bookings Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Senarai Tempahan</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengguna</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Makmal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tujuan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarikh & Masa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody id="bookingsTableBody" class="bg-white divide-y divide-gray-200">
                        <!-- Bookings will be populated here -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal for Add/Edit Booking -->
    <div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 max-h-screen overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 id="modalTitle" class="text-xl font-semibold text-gray-800">Tempahan Baru</h3>
                    <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            <form id="bookingForm" class="p-6 space-y-4">
                <input type="hidden" id="bookingId">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pengguna</label>
                    <input type="text" id="customerName" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No Telefon</label>
                    <input type="text" id="customerPhone" required placeholder="cth: 011-33105271"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Makmal Komputer</label>
                    <select id="vehicleType" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Pilih Makmal</option>
                        <option value="Makmal A (30 PC)">Makmal A (30 PC)</option>
                        <option value="Makmal B (25 PC)">Makmal B (25 PC)</option>
                        <option value="Makmal C (20 PC)">Makmal C (20 PC)</option>
                        <option value="Makmal D (35 PC)">Makmal D (35 PC)</option>
                        <option value="Makmal Mac (15 iMac)">Makmal Mac (15 iMac)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bilangan Pengguna</label>
                    <input type="number" id="plateNumber" required min="1" max="35" placeholder="Bilangan pelajar/peserta"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tujuan Penggunaan</label>
                    <select id="serviceType" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Pilih Tujuan</option>
                        <option value="Kuliah/Pengajaran">Kuliah/Pengajaran</option>
                        <option value="Ujian/Peperiksaan">Ujian/Peperiksaan</option>
                        <option value="Workshop/Latihan">Workshop/Latihan</option>
                        <option value="Projek Pelajar">Projek Pelajar</option>
                        <option value="Penyelidikan">Penyelidikan</option>
                        <option value="Persidangan/Seminar">Persidangan/Seminar</option>
                        <option value="Lain-lain">Lain-lain</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tarikh Penggunaan</label>
                    <input type="date" id="bookingDate" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Masa Mula</label>
                    <select id="bookingTime" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="">Pilih Masa Mula</option>
                        <option value="08:00-10:00">08:00 - 10:00</option>
                        <option value="10:00-12:00">10:00 - 12:00</option>
                        <option value="14:00-16:00">14:00 - 16:00</option>
                        <option value="16:00-18:00">16:00 - 18:00</option>
                        <option value="19:00-21:00">19:00 - 21:00 (Malam)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select id="bookingStatus" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="menunggu">Menunggu</option>
                        <option value="sedang_guna">Sedang Guna</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                    <textarea id="notes" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                              placeholder="Catatan tambahan (pilihan)"></textarea>
                </div>

                <div class="flex space-x-3 pt-4">
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg font-semibold transition duration-200">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                    <button type="button" id="cancelBtn" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg font-semibold transition duration-200">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-4">
            <div class="p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Padam Tempahan</h3>
                <p class="text-sm text-gray-500 mb-6">Adakah anda pasti ingin memadam tempahan ini? Tindakan ini tidak boleh dibatalkan.</p>
                <div class="flex space-x-3">
                    <button id="confirmDelete" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg font-semibold transition duration-200">
                        Padam
                    </button>
                    <button id="cancelDelete" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 py-2 px-4 rounded-lg font-semibold transition duration-200">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Data storage (in real Laravel app, this would be database)
        let bookings = JSON.parse(localStorage.getItem('labBookings')) || [];
        let currentBookingId = null;
        let deleteBookingId = null;

        // DOM elements
        const addBookingBtn = document.getElementById('addBookingBtn');
        const bookingModal = document.getElementById('bookingModal');
        const deleteModal = document.getElementById('deleteModal');
        const closeModal = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        const bookingForm = document.getElementById('bookingForm');
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const confirmDelete = document.getElementById('confirmDelete');
        const cancelDelete = document.getElementById('cancelDelete');

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('bookingDate').setAttribute('min', today);
            
            renderBookings();
            updateStats();
        });

        // Event listeners
        addBookingBtn.addEventListener('click', () => openModal());
        closeModal.addEventListener('click', () => closeModalHandler());
        cancelBtn.addEventListener('click', () => closeModalHandler());
        bookingForm.addEventListener('submit', handleSubmit);
        searchInput.addEventListener('input', filterBookings);
        statusFilter.addEventListener('change', filterBookings);
        confirmDelete.addEventListener('click', handleDelete);
        cancelDelete.addEventListener('click', () => deleteModal.classList.add('hidden'));

        // Modal handlers
        function openModal(booking = null) {
            currentBookingId = booking ? booking.id : null;
            document.getElementById('modalTitle').textContent = booking ? 'Edit Tempahan' : 'Tempahan Baru';
            
            if (booking) {
                document.getElementById('bookingId').value = booking.id;
                document.getElementById('customerName').value = booking.customerName;
                document.getElementById('customerPhone').value = booking.customerPhone;
                document.getElementById('vehicleType').value = booking.vehicleType;
                document.getElementById('plateNumber').value = booking.plateNumber;
                document.getElementById('serviceType').value = booking.serviceType;
                document.getElementById('bookingDate').value = booking.bookingDate;
                document.getElementById('bookingTime').value = booking.bookingTime;
                document.getElementById('bookingStatus').value = booking.status;
                document.getElementById('notes').value = booking.notes || '';
            } else {
                bookingForm.reset();
                document.getElementById('bookingStatus').value = 'menunggu';
            }
            
            bookingModal.classList.remove('hidden');
            bookingModal.classList.add('flex');
        }

        function closeModalHandler() {
            bookingModal.classList.add('hidden');
            bookingModal.classList.remove('flex');
            bookingForm.reset();
            currentBookingId = null;
        }

        // Form submission
        function handleSubmit(e) {
            e.preventDefault();
            
            const formData = {
                id: currentBookingId || Date.now(),
                customerName: document.getElementById('customerName').value,
                customerPhone: document.getElementById('customerPhone').value,
                vehicleType: document.getElementById('vehicleType').value,
                plateNumber: document.getElementById('plateNumber').value,
                serviceType: document.getElementById('serviceType').value,
                bookingDate: document.getElementById('bookingDate').value,
                bookingTime: document.getElementById('bookingTime').value,
                status: document.getElementById('bookingStatus').value,
                notes: document.getElementById('notes').value,
                createdAt: currentBookingId ? bookings.find(b => b.id == currentBookingId).createdAt : new Date().toISOString()
            };

            if (currentBookingId) {
                // Update existing booking
                const index = bookings.findIndex(b => b.id == currentBookingId);
                bookings[index] = formData;
                showNotification('Tempahan berjaya dikemaskini!', 'success');
            } else {
                // Add new booking
                bookings.push(formData);
                showNotification('Tempahan baru berjaya ditambah!', 'success');
            }

            localStorage.setItem('labBookings', JSON.stringify(bookings));
            closeModalHandler();
            renderBookings();
            updateStats();
        }

        // Render bookings table
        function renderBookings(filteredBookings = null) {
            const bookingsToRender = filteredBookings || bookings;
            const tbody = document.getElementById('bookingsTableBody');
            
            if (bookingsToRender.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-calendar-times text-4xl mb-4 text-gray-300"></i>
                            <p class="text-lg">Tiada tempahan dijumpai</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = bookingsToRender.map(booking => `
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-6 py-4">
                        <div>
                            <div class="text-sm font-medium text-gray-900">${booking.customerName}</div>
                            <div class="text-sm text-gray-500">${booking.customerPhone}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div>
                            <div class="text-sm font-medium text-gray-900">${booking.vehicleType}</div>
                            <div class="text-sm text-gray-500">${booking.plateNumber} orang</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">${booking.serviceType}</td>
                    <td class="px-6 py-4">
                        <div>
                            <div class="text-sm font-medium text-gray-900">${formatDate(booking.bookingDate)}</div>
                            <div class="text-sm text-gray-500">${booking.bookingTime}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full ${getStatusClass(booking.status)}">
                            ${getStatusText(booking.status)}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium space-x-2">
                        <button onclick="openModal(${JSON.stringify(booking).replace(/"/g, '&quot;')})" 
                                class="text-indigo-600 hover:text-indigo-900 transition duration-150">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="confirmDeleteBooking(${booking.id})" 
                                class="text-red-600 hover:text-red-900 transition duration-150">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        // Filter bookings
        function filterBookings() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            
            const filtered = bookings.filter(booking => {
                const matchesSearch = booking.customerName.toLowerCase().includes(searchTerm) ||
                                    booking.serviceType.toLowerCase().includes(searchTerm) ||
                                    booking.vehicleType.toLowerCase().includes(searchTerm) ||
                                    booking.customerPhone.toLowerCase().includes(searchTerm);
                
                const matchesStatus = !statusFilter || booking.status === statusFilter;
                
                return matchesSearch && matchesStatus;
            });
            
            renderBookings(filtered);
        }

        // Delete booking
        function confirmDeleteBooking(id) {
            deleteBookingId = id;
            deleteModal.classList.remove('hidden');
            deleteModal.classList.add('flex');
        }

        function handleDelete() {
            // Remove booking from array
            bookings = bookings.filter(b => b.id != deleteBookingId);
            
            // Update localStorage
            localStorage.setItem('labBookings', JSON.stringify(bookings));
            
            // Close modal
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
            
            // Re-render table and update stats
            renderBookings();
            updateStats();
            
            // Show success notification
            showNotification('Tempahan berjaya dipadam!', 'success');
            
            // Reset deleteBookingId
            deleteBookingId = null;
        }

        // Update statistics
        function updateStats() {
            const completed = bookings.filter(b => b.status === 'selesai').length;
            const pending = bookings.filter(b => b.status === 'menunggu').length;
            const inProgress = bookings.filter(b => b.status === 'sedang_guna').length;
            const total = bookings.length;

            document.getElementById('completedCount').textContent = completed;
            document.getElementById('pendingCount').textContent = pending;
            document.getElementById('inProgressCount').textContent = inProgress;
            document.getElementById('totalCount').textContent = total;
        }

        // Utility functions
        function getStatusClass(status) {
            switch(status) {
                case 'selesai': return 'bg-green-100 text-green-800';
                case 'sedang_guna': return 'bg-blue-100 text-blue-800';
                case 'menunggu': return 'bg-yellow-100 text-yellow-800';
                default: return 'bg-gray-100 text-gray-800';
            }
        }

        function getStatusText(status) {
            switch(status) {
                case 'selesai': return 'Selesai';
                case 'sedang_guna': return 'Sedang Guna';
                case 'menunggu': return 'Menunggu';
                default: return status;
            }
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('ms-MY', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });
        }

        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white font-semibold transition-all duration-300 transform translate-x-full ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            }`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Add some sample data if none exists
        if (bookings.length === 0) {
            const sampleBookings = [
                {
                    id: 1,
                    customerName: 'Ahmad Faiz',
                    customerPhone: 'A12345678',
                    vehicleType: 'Makmal A (30 PC)',
                    plateNumber: '25',
                    serviceType: 'Kuliah/Pengajaran',
                    bookingDate: '2024-01-15',
                    bookingTime: '08:00-10:00',
                    status: 'menunggu',
                    notes: 'Kuliah Pengaturcaraan Java',
                    createdAt: new Date().toISOString()
                },
                {
                    id: 2,
                    customerName: 'Dr. Siti Aminah',
                    customerPhone: 'S98765432',
                    vehicleType: 'Makmal Mac (15 iMac)',
                    plateNumber: '12',
                    serviceType: 'Workshop/Latihan',
                    bookingDate: '2024-01-16',
                    bookingTime: '14:00-16:00',
                    status: 'sedang_guna',
                    notes: 'Workshop Design Grafik',
                    createdAt: new Date().toISOString()
                },
                {
                    id: 3,
                    customerName: 'Prof. Rahman',
                    customerPhone: 'P11223344',
                    vehicleType: 'Makmal B (25 PC)',
                    plateNumber: '20',
                    serviceType: 'Ujian/Peperiksaan',
                    bookingDate: '2024-01-14',
                    bookingTime: '10:00-12:00',
                    status: 'selesai',
                    notes: 'Ujian Akhir Semester',
                    createdAt: new Date().toISOString()
                }
            ];
            
            bookings = sampleBookings;
            localStorage.setItem('labBookings', JSON.stringify(bookings));
            renderBookings();
            updateStats();
        }
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'96afdce8563d9c2d',t:'MTc1NDQ5NzI0MC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
<?php /**PATH C:\xampp\htdocs\SistemTempahanBengkelWeb\resources\views/index.blade.php ENDPATH**/ ?>