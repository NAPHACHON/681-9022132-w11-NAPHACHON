<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการผู้เขียนบทความ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Noto Sans Thai', sans-serif; }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 25px 50px rgba(0,0,0,0.12); }
        .fade-in { animation: fadeIn 0.6s ease forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen flex flex-col">

    <?php include 'topbanner.php'; ?>
    <?php include 'menu.php'; ?>

    <!-- Hero Section -->
    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12 fade-in">
            <div class="w-24 h-24 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-indigo-500/30 rotate-6 hover:rotate-0 transition-transform">
                <i class="fas fa-pen-fancy text-white text-4xl"></i>
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-800 mb-4">
                ยินดีต้อนรับสู่ระบบจัดการ<span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">ผู้เขียนบทความ</span>
            </h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">
                ระบบสำหรับเก็บข้อมูลผู้เขียนบทความ สามารถเพิ่ม แก้ไข ลบ และค้นหาข้อมูลได้อย่างสะดวก
            </p>
        </div>

        <?php
        include 'connectdb.php';
        $result = $conn->query("SELECT COUNT(*) as total FROM authors");
        $row = $result->fetch_assoc();
        $total = $row['total'];
        $conn->close();
        ?>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-12">
            <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100 fade-in" style="animation-delay: 0.1s">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-users text-indigo-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">ผู้เขียนทั้งหมด</p>
                        <p class="text-3xl font-extrabold text-slate-800"><?= $total ?></p>
                    </div>
                </div>
            </div>
            <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100 fade-in" style="animation-delay: 0.2s">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-user-plus text-emerald-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">เพิ่มผู้เขียนใหม่</p>
                        <a href="topic_add.php" class="text-emerald-600 font-bold hover:underline">คลิกที่นี่ →</a>
                    </div>
                </div>
            </div>
            <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100 fade-in" style="animation-delay: 0.3s">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-list text-purple-600 text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500">ดูรายชื่อทั้งหมด</p>
                        <a href="topic_list.php" class="text-purple-600 font-bold hover:underline">คลิกที่นี่ →</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Action Buttons -->
        <div class="flex flex-wrap justify-center gap-4 fade-in" style="animation-delay: 0.4s">
            <a href="topic_list.php" class="group bg-white rounded-2xl px-8 py-5 shadow-sm border border-slate-100 hover:shadow-xl hover:border-indigo-200 transition-all flex items-center gap-4">
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center group-hover:bg-indigo-200 transition-colors">
                    <i class="fas fa-table text-indigo-600 text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-slate-800">ดูข้อมูลทั้งหมด</p>
                    <p class="text-slate-400 text-sm">Card & Table View</p>
                </div>
            </a>
            <a href="topic_add.php" class="group bg-white rounded-2xl px-8 py-5 shadow-sm border border-slate-100 hover:shadow-xl hover:border-emerald-200 transition-all flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center group-hover:bg-emerald-200 transition-colors">
                    <i class="fas fa-plus text-emerald-600 text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-slate-800">เพิ่มผู้เขียนใหม่</p>
                    <p class="text-slate-400 text-sm">กรอกฟอร์มข้อมูล</p>
                </div>
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-6 text-slate-400 text-sm border-t border-slate-200/60">
        <p>&copy; 2026 Author Management System | PHP + MySQL + Tailwind CSS</p>
    </footer>
</body>
</html>
