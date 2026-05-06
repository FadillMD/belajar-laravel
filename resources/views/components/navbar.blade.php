    <!-- ==========================================
         NAVBAR SECTION (Classic Dark Dropdown)
    =========================================== -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center relative">
            
            <!-- Logo First Cable -->
            <a href="#" class="text-2xl font-black text-red-600 tracking-tighter italic z-10">
                FIRST<span class="text-gray-900">CABLE</span>
            </a>
            
            <!-- Menu Navigasi Desktop -->
            <div class="hidden md:flex h-full text-sm font-semibold text-gray-700">
                
                <!-- MENU BIASA -->
                <div class="h-full flex items-center px-4 border-b-4 border-transparent hover:border-red-600 transition-colors duration-300">
                    <a href="#" class="hover:text-red-600 transition">Tentang Kami</a>
                </div>

                <!-- MENU PRODUK (Classic Dropdown) -->
                <div class="group h-full flex items-center px-4 border-b-4 border-transparent hover:border-red-600 transition-colors duration-300 cursor-pointer">
                    <a href="#" class="group-hover:text-red-600 transition flex items-center gap-1.5">
                        Produk
                        <!-- Ikon Panah Bawah -->
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                    
                    <!-- Dropdown Panel (Hitam seperti di referensi) -->
                    <!-- Menggunakan absolute top-full agar jatuh tepat di bawah menu navigasi -->
                    <div class="absolute left-auto top-full w-72 bg-black shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 ease-in-out transform translate-y-2 group-hover:translate-y-0 z-50">
                        <ul class="flex flex-col py-2">
                            <li>
                                <a href="#" class="flex items-center justify-between px-6 py-3 text-[13px] text-gray-300 hover:text-white hover:bg-red-600 transition-colors duration-200">
                                    Low Voltage Cables
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center justify-between px-6 py-3 text-[13px] text-gray-300 hover:text-white hover:bg-red-600 transition-colors duration-200">
                                    Medium Voltage Cables
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center justify-between px-6 py-3 text-[13px] text-gray-300 hover:text-white hover:bg-red-600 transition-colors duration-200">
                                    High Voltage Cables
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="block px-6 py-3 text-[13px] text-gray-300 hover:text-white hover:bg-red-600 transition-colors duration-200">
                                    Instrumentation Cables
                                </a>
                            </li>
                            <li>
                                <a href="#" class="block px-6 py-3 text-[13px] text-gray-300 hover:text-white hover:bg-red-600 transition-colors duration-200">
                                    Fire Resistant Cables
                                </a>
                            </li>
                            <li>
                                <a href="#" class="block px-6 py-3 text-[13px] text-gray-300 hover:text-white hover:bg-red-600 transition-colors duration-200">
                                    Metal Corrugated Armoured Cables
                                </a>
                            </li>
                            <li>
                                <a href="#" class="block px-6 py-3 text-[13px] text-gray-300 hover:text-white hover:bg-red-600 transition-colors duration-200">
                                    PV Solar Cables
                                </a>
                            </li>
                            <li>
                                <a href="#" class="block px-6 py-3 text-[13px] text-gray-300 hover:text-white hover:bg-red-600 transition-colors duration-200">
                                    Marine Cables
                                </a>
                            </li>
                            <li>
                                <a href="#" class="block px-6 py-3 text-[13px] text-gray-300 hover:text-white hover:bg-red-600 transition-colors duration-200">
                                    Airfield Lighting Cables
                                </a>
                            </li>
                            <li>
                                <a href="#" class="block px-6 py-3 text-[13px] text-gray-300 hover:text-white hover:bg-red-600 transition-colors duration-200">
                                    Bare Conductor
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- MENU BIASA -->
                <div class="h-full flex items-center px-4 border-b-4 border-transparent hover:border-red-600 transition-colors duration-300">
                    <a href="#" class="hover:text-red-600 transition">Solusi</a>
                </div>
                <div class="h-full flex items-center px-4 border-b-4 border-transparent hover:border-red-600 transition-colors duration-300">
                    <a href="#" class="hover:text-red-600 transition">Inovasi</a>
                </div>
                <div class="h-full flex items-center px-4 border-b-4 border-transparent hover:border-red-600 transition-colors duration-300">
                    <a href="#" class="hover:text-red-600 transition">Hubungi kami</a>
                </div>
            </div>
            
            <!-- Pemilih Bahasa & Pencarian (Opsional) -->
            <div class="flex items-center space-x-4 z-10">
                <!-- Ikon Kaca Pembesar (Search) seperti di referensi -->
                <button class="text-gray-500 hover:text-red-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-xs border border-gray-300 rounded bg-gray-100 hover:bg-gray-200 transition">ENG</button>
                    <button class="px-3 py-1 text-xs border border-red-600 rounded bg-red-600 text-white font-bold hover:bg-red-700 transition">ID</button>
                </div>
            </div>
            
        </div>
    </nav>