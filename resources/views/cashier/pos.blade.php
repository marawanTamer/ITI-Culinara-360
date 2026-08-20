<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cashier POS Interface</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                "surface-container": "#f1edec",
                "surface-variant": "#e5e2e1",
                "on-surface-variant": "#46474a",
                "surface": "#fdf8f8",
                "on-surface": "#1c1b1b",
                "primary": "#000000",
                "on-primary": "#ffffff",
                "secondary-container": "#d6e0f4",
                "outline-variant": "#c7c6ca",
                "error": "#ba1a1a",
                "error-container": "#ffdad6"
            }
          },
        },
      }
    </script>
    <style>
        body { background-color: #F3F4F6; }
        .pos-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            height: calc(100vh - 64px); 
        }
        .menu-scroll {
            flex-grow: 1;
            overflow-y: auto;
            min-height: 0;
        }
        .order-scroll {
            flex-grow: 1;
            overflow-y: auto;
            min-height: 0;
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #F3F4F6; }
        ::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #9CA3AF; }
        
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="text-on-background font-body-md overflow-hidden" x-data="posApp()">

<!-- Top Navigation -->
<header class="fixed top-0 left-0 w-full z-50 flex justify-between items-center px-4 h-16 bg-surface border-b border-outline-variant shadow-sm md:flex">
    <div class="flex items-center gap-4">
        <span class="text-headline-md font-bold text-tertiary">Burger Factory</span>
    </div>
    <div class="flex items-center gap-4">
        <!-- Recent Orders Button -->
        <button @click="showOrdersModal = true" class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-variant transition-colors border border-outline-variant text-sm font-semibold text-on-surface-variant">
            <span class="material-symbols-outlined text-[20px]">history</span>
            <span class="hidden md:inline">Recent Orders</span>
        </button>
        <!-- Search -->
        <button class="p-2 text-on-surface-variant hover:bg-surface-container transition-colors rounded-full" @click="toggleSearch()">
            <span class="material-symbols-outlined">search</span>
        </button>
        
        <!-- Notifications Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false" class="p-2 text-on-surface-variant hover:bg-surface-container transition-colors rounded-full relative">
                <span class="material-symbols-outlined">notifications</span>
                <template x-if="notifications.length > 0">
                    <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-error rounded-full"></span>
                </template>
            </button>
            <div x-show="open" x-cloak class="absolute right-0 mt-2 w-72 bg-white rounded-lg shadow-lg border border-outline-variant z-50 py-2 max-h-96 overflow-y-auto">
                <div class="px-4 py-2 border-b border-outline-variant font-bold text-on-surface">Notifications</div>
                <template x-if="notifications.length === 0">
                    <div class="px-4 py-3 text-sm text-on-surface-variant text-center">No new notifications</div>
                </template>
                <template x-for="notif in notifications" :key="notif.id">
                    <div class="px-4 py-3 hover:bg-surface-container cursor-pointer text-sm flex justify-between items-start" @click="markNotificationRead(notif.id)">
                        <span x-text="notif.data.message" class="text-on-surface"></span>
                        <span class="material-symbols-outlined text-[16px] text-green-500 hover:text-green-700" title="Mark as read">check</span>
                    </div>
                </template>
            </div>
        </div>

        <!-- Branch Selector Dropdown -->
        @if(Auth::user() && Auth::user()->role === 'super_admin')
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false" class="p-2 text-on-surface-variant hover:bg-surface-container transition-colors rounded-full">
                <span class="material-symbols-outlined">storefront</span>
            </button>
            <div x-show="open" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-outline-variant z-50 py-2">
                <div class="px-4 py-2 border-b border-outline-variant font-bold text-sm text-on-surface">Select Branch</div>
                <template x-for="branch in branches" :key="branch.id">
                    <div class="px-4 py-2 hover:bg-surface-container cursor-pointer text-sm" 
                         :class="activeBranchId == branch.id ? 'font-bold bg-secondary-container' : ''"
                         @click="switchBranch(branch.id)" 
                         x-text="branch.name">
                    </div>
                </template>
            </div>
        </div>
        @endif
        
        <!-- User Profile Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <div @click="open = !open" @click.outside="open = false" class="flex items-center gap-2 bg-surface-container px-3 py-1.5 rounded-full border border-outline-variant cursor-pointer hover:bg-surface-variant transition">
                <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-sm">
                    {{ substr(Auth::user()->name ?? 'CA', 0, 2) }}
                </div>
                <div class="text-sm font-semibold truncate max-w-[100px]">{{ Auth::user()->name ?? 'Cashier' }}</div>
            </div>
            <div x-show="open" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-outline-variant z-50 py-2">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-on-surface hover:bg-surface-container">Profile Settings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-error hover:bg-error-container">Logout</button>
                </form>
            </div>
        </div>
        
        <!-- AI Assistant -->
        <button @click="toggleAI()" class="px-4 py-2 bg-primary text-on-primary rounded-lg font-label-md hover:opacity-90 transition-opacity flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">smart_toy</span> AI Assistant
        </button>
    </div>
</header>

<!-- Main Content Area -->
<main class="mt-16 pos-grid relative">
    
    <!-- Lockdown Overlay -->
    <div x-show="isLockedDown" x-cloak class="absolute inset-0 z-40 bg-error bg-opacity-90 flex flex-col items-center justify-center text-white p-8 text-center backdrop-blur-sm">
        <span class="material-symbols-outlined text-[80px] mb-4">gpp_bad</span>
        <h1 class="text-4xl font-bold mb-2">Emergency Lockdown</h1>
        <p class="text-xl">This branch has been locked down by the Owner. All POS transactions are currently suspended.</p>
        <p class="mt-4 opacity-80">Please contact administration for further details.</p>
    </div>
    
    <!-- Left Side: Menu Grid -->
    <section class="flex flex-col bg-background border-r border-outline-variant relative h-full overflow-hidden">
        
        <!-- Search Bar -->
        <div x-show="showSearch" x-transition class="p-4 bg-surface border-b border-outline-variant">
            <input type="text" x-ref="searchInput" x-model="searchQuery" placeholder="Search products by name..." class="w-full rounded-lg border-outline-variant shadow-sm focus:ring-primary focus:border-primary">
            <div x-show="searchQuery && filteredItems().length === 0" class="mt-2 text-sm text-on-surface-variant">No products found.</div>
        </div>

        <!-- Filters / Categories -->
        <div class="p-4 border-b border-outline-variant bg-surface flex items-center gap-2 overflow-x-auto whitespace-nowrap">
            <button 
                @click="activeCategory = null"
                :class="activeCategory === null ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container text-on-surface hover:bg-surface-variant border-outline-variant'"
                class="px-4 py-2 rounded-full font-label-md transition-colors border">
                All Items
            </button>
            <template x-for="category in categories" :key="category.id">
                <button 
                    @click="activeCategory = category.id"
                    :class="activeCategory === category.id ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container text-on-surface hover:bg-surface-variant border-outline-variant'"
                    class="px-4 py-2 rounded-full font-label-md transition-colors border"
                    x-text="category.name">
                </button>
            </template>
        </div>
        
        <!-- Grid Content -->
        <div class="p-4 menu-scroll grid grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 gap-4 pb-8">
            <template x-for="item in filteredItems()" :key="item.id">
                <div @click="addToCart(item)" class="bg-surface rounded-xl border border-outline-variant shadow-sm hover:shadow-md transition-all cursor-pointer flex flex-col group relative overflow-hidden h-[280px]">
                    <div class="h-40 bg-surface-container relative shrink-0">
                        <img :src="getImageUrl(item.image)" :alt="item.name" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/400?text=No+Image';"/>
                    </div>
                    <div class="p-3 flex-grow flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-on-surface truncate text-[15px]" x-text="item.name"></h3>
                            <p class="text-xs text-on-surface-variant line-clamp-2 mt-1 leading-snug" x-text="item.description"></p>
                        </div>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="font-bold text-primary text-base" x-text="formatPrice(item.price)"></span>
                            <button class="w-7 h-7 rounded-full bg-secondary-container text-on-surface flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        
        <!-- Status Bar -->
        <div class="mt-auto bg-surface border-t border-outline-variant p-2 px-4 flex items-center justify-between">
            <div class="flex items-center gap-2 text-on-surface-variant text-sm font-semibold">
                <span class="material-symbols-outlined text-[16px] text-green-500">wifi</span>
                Branch: <span x-text="getBranchName()"></span>
            </div>
        </div>

        <!-- AI Assistant Slide Over -->
        <div x-show="showAI" x-transition.origin.right x-cloak class="absolute top-0 right-0 w-80 h-full bg-surface shadow-2xl border-l border-outline-variant flex flex-col z-20">
            <div class="p-4 border-b border-outline-variant flex justify-between items-center bg-primary text-on-primary">
                <h3 class="font-bold flex items-center gap-2"><span class="material-symbols-outlined">smart_toy</span> AI Assistant</h3>
                <button @click="toggleAI()" class="hover:opacity-75"><span class="material-symbols-outlined">close</span></button>
            </div>
            <div class="flex-grow p-4 overflow-y-auto bg-surface-container flex flex-col gap-3">
                <!-- Chat History -->
                <template x-for="(msg, index) in aiChat" :key="index">
                    <div :class="msg.role === 'user' ? 'self-end bg-blue-100 text-blue-900' : 'self-start bg-white text-on-surface border border-outline-variant'" class="p-2 rounded-lg max-w-[85%] text-sm shadow-sm" x-text="msg.text"></div>
                </template>
                <div x-show="isAILoading" class="self-start bg-white text-on-surface border border-outline-variant p-2 rounded-lg max-w-[85%] text-sm shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined animate-spin text-[16px]">refresh</span> Thinking...
                </div>
            </div>
            <div class="p-3 border-t border-outline-variant bg-surface">
                <form @submit.prevent="sendAIMessage" class="flex gap-2">
                    <input type="text" x-model="aiInput" placeholder="Ask something..." class="flex-grow text-sm rounded border-outline-variant px-2 py-1 focus:ring-primary focus:border-primary">
                    <button type="submit" class="bg-primary text-on-primary rounded px-3 py-1 text-sm hover:opacity-90">Send</button>
                </form>
            </div>
        </div>

    </section>

    <!-- Right Side: Order Summary -->
    <section class="bg-surface flex flex-col h-full border-l border-outline-variant shadow-[-4px_0_15px_-3px_rgba(0,0,0,0.05)] relative z-10 overflow-hidden">
        
        <!-- Order Header -->
        <div class="p-4 border-b border-outline-variant bg-surface-container">
            <div class="flex justify-between items-center mb-2">
                <h2 class="text-xl font-bold text-on-surface" x-text="'Order #' + orderId"></h2>
                <span class="px-2 py-1 bg-secondary-container text-on-surface rounded font-mono text-sm" x-text="currentTime"></span>
            </div>
            
            <!-- Toggle -->
            <div class="flex bg-surface-variant rounded-lg p-1 mb-3">
                <button @click="orderType = 'Dine-in'" :class="orderType === 'Dine-in' ? 'bg-surface shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant'" class="flex-1 py-1.5 rounded-md font-semibold text-center transition-colors text-sm">Dine-in</button>
                <button @click="orderType = 'Takeaway'" :class="orderType === 'Takeaway' ? 'bg-surface shadow-sm' : 'text-on-surface-variant hover:bg-surface-variant'" class="flex-1 py-1.5 rounded-md font-semibold text-center transition-colors text-sm">Takeaway</button>
            </div>

            <!-- Table Selection (Only for Dine-in) -->
            <div x-show="orderType === 'Dine-in'" x-transition class="mt-3">
                <div class="text-sm font-semibold text-on-surface-variant mb-2">Select Table:</div>
                <div class="grid grid-cols-4 gap-2">
                    <template x-for="i in 12" :key="i">
                        <button type="button" 
                            @click="if(!occupiedTables.includes(i.toString())) tableNumber = i"
                            :class="{
                                'bg-red-500 text-white cursor-not-allowed border-red-600': occupiedTables.includes(i.toString()),
                                'bg-green-500 text-white border-green-600': !occupiedTables.includes(i.toString()) && tableNumber === i,
                                'bg-white text-on-surface border-outline': !occupiedTables.includes(i.toString()) && tableNumber !== i
                            }"
                            class="py-2 rounded border font-bold text-sm flex items-center justify-center transition-colors">
                            <span x-text="'T' + i"></span>
                        </button>
                    </template>
                </div>
                <div class="flex items-center gap-4 mt-2 text-xs text-on-surface-variant justify-center">
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-red-500"></span> Occupied</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-surface border border-outline-variant"></span> Available</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-500"></span> Selected</span>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="flex-grow p-4 order-scroll">
            <template x-if="cart.length === 0">
                <div class="flex flex-col items-center justify-center h-full text-on-surface-variant opacity-50">
                    <span class="material-symbols-outlined text-4xl mb-2">shopping_cart</span>
                    <p>Order is empty</p>
                </div>
            </template>
            
            <template x-for="item in cart" :key="item.id">
                <div class="flex items-start justify-between mb-4 pb-2 border-b border-outline-variant group">
                    <div class="flex-grow">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-on-surface text-sm" x-text="item.name"></span>
                            <span class="font-mono text-on-surface text-sm" x-text="formatPrice(item.price * item.quantity)"></span>
                        </div>
                        <div class="text-xs text-blue-500 mt-1 cursor-pointer hover:underline" @click="editNotes(item)" x-text="item.notes ? 'Note: '+item.notes : '+ Add notes'"></div>
                        <div class="flex items-center gap-3 mt-2">
                            <button @click="decreaseQuantity(item)" class="w-6 h-6 rounded bg-surface-container border flex items-center justify-center hover:bg-surface-variant">
                                <span class="material-symbols-outlined text-[14px]">remove</span>
                            </button>
                            <span class="font-bold w-4 text-center text-sm" x-text="item.quantity"></span>
                            <button @click="increaseQuantity(item)" class="w-6 h-6 rounded bg-surface-container border flex items-center justify-center hover:bg-surface-variant">
                                <span class="material-symbols-outlined text-[14px]">add</span>
                            </button>
                        </div>
                    </div>
                    <button @click="removeFromCart(item)" class="ml-4 p-1 text-error opacity-0 group-hover:opacity-100 transition-opacity rounded hover:bg-error-container">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                </div>
            </template>
        </div>

        <!-- Order Totals & Actions -->
        <div class="p-4 bg-surface border-t border-outline-variant shadow-lg">
            
            <!-- Promo Code -->
            <div class="flex items-center gap-2 mb-4">
                <input type="text" x-model="promoCode" placeholder="Promo Code" class="w-full text-sm rounded border-outline-variant px-2 py-1.5 focus:ring-primary focus:border-primary uppercase" :disabled="promoApplied">
                <button @click="applyPromo()" :disabled="promoApplied || !promoCode || cart.length === 0" class="bg-primary text-on-primary px-3 py-1.5 rounded text-sm font-semibold hover:opacity-90 disabled:opacity-50 whitespace-nowrap transition-colors">
                    <span x-text="isApplyingPromo ? '...' : (promoApplied ? 'Applied' : 'Apply')"></span>
                </button>
                <button x-show="promoApplied" @click="removePromo()" class="text-error hover:bg-error-container p-1 rounded transition-colors"><span class="material-symbols-outlined text-[18px]">close</span></button>
            </div>
            <div x-show="promoMessage" x-text="promoMessage" class="text-xs mb-3 font-semibold" :class="promoApplied ? 'text-green-600' : 'text-error'"></div>

            <div class="space-y-2 mb-4 text-sm">
                <div class="flex justify-between text-on-surface-variant">
                    <span>Subtotal</span>
                    <span class="font-mono" x-text="formatPrice(subtotal)"></span>
                </div>
                <div class="flex justify-between text-green-600 font-semibold" x-show="discountAmount > 0">
                    <span>Discount</span>
                    <span class="font-mono" x-text="'-' + formatPrice(discountAmount)"></span>
                </div>
                <div class="flex justify-between text-on-surface-variant">
                    <span>Tax (14%)</span>
                    <span class="font-mono" x-text="formatPrice(tax)"></span>
                </div>
                <div class="flex justify-between text-lg pt-2 border-t font-bold text-on-surface">
                    <span>Total</span>
                    <span class="font-mono" x-text="formatPrice(total)"></span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button @click="cancelOrder()" class="py-3 px-4 bg-surface text-on-surface border border-outline rounded-lg hover:bg-surface-variant transition-colors flex items-center justify-center gap-2 font-semibold text-sm">
                    <span class="material-symbols-outlined text-[18px]">close</span> Cancel
                </button>
                <button @click="placeOrder()" :disabled="cart.length === 0 || isPlacingOrder || (orderType === 'Dine-in' && !tableNumber)" class="py-3 px-4 bg-orange-500 text-white rounded-lg hover:opacity-90 transition-opacity flex items-center justify-center gap-2 disabled:opacity-50 font-semibold text-sm">
                    <span x-text="isPlacingOrder ? 'Processing...' : 'Place Order'"></span>
                    <span class="material-symbols-outlined text-[18px]" x-show="!isPlacingOrder">arrow_forward</span>
                </button>
            </div>
            <div x-show="orderType === 'Dine-in' && !tableNumber" class="text-xs text-error mt-2 text-center">Table Selection is required for Dine-in</div>
        </div>
    </section>

    <!-- Receipt Modal -->
    <div x-show="showReceipt" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-60 backdrop-blur-sm p-4 print:bg-white print:p-0 print:block">
        <div class="bg-white text-black w-full max-w-[350px] rounded-xl shadow-2xl overflow-hidden flex flex-col max-h-full print:shadow-none print:w-[80mm] print:max-w-[80mm] print:m-0 print:p-0">
            <!-- Modal Header (No Print) -->
            <div class="bg-surface-container-high p-3 flex justify-between items-center border-b border-outline-variant print:hidden">
                <h3 class="font-bold">Order Success</h3>
                <button @click="showReceipt = false; resetCart()" class="text-on-surface hover:text-error"><span class="material-symbols-outlined">close</span></button>
            </div>
            
            <!-- Receipt Content (Printable) -->
            <div id="printable-receipt" class="p-6 bg-white overflow-y-auto flex-grow font-mono text-sm print:p-0 print:overflow-visible text-black">
                <div class="text-center mb-6">
                    <img src="/images/logo.jpg" alt="Logo" class="w-16 h-16 mx-auto rounded-full mb-2 grayscale">
                    <h2 class="text-xl font-bold uppercase tracking-widest">Burger Factory</h2>
                    <p class="text-xs mt-1" x-text="getBranchName()"></p>
                    <p class="text-xs mt-1">Tax ID: 123-456-789</p>
                </div>
                
                <div class="border-t border-b border-dashed border-gray-400 py-3 mb-4 space-y-1 text-xs">
                    <div class="flex justify-between"><span>Order:</span> <span class="font-bold" x-text="'#' + (lastOrder?.id || '')"></span></div>
                    <div class="flex justify-between"><span>Date:</span> <span x-text="lastOrder?.date || ''"></span></div>
                    <div class="flex justify-between"><span>Type:</span> <span class="uppercase" x-text="lastOrder?.type || ''"></span></div>
                    <div class="flex justify-between" x-show="lastOrder?.type === 'dine-in'"><span>Table:</span> <span x-text="lastOrder?.table_number || ''"></span></div>
                    <div class="flex justify-between"><span>Cashier:</span> <span x-text="lastOrder?.cashier || ''"></span></div>
                </div>

                <table class="w-full mb-4 text-xs">
                    <thead>
                        <tr class="border-b border-gray-400 text-left">
                            <th class="py-1 w-2/3">Item</th>
                            <th class="py-1 text-center">Qty</th>
                            <th class="py-1 text-right">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="item in (lastOrder?.items || [])" :key="item.id">
                            <tr>
                                <td class="py-1 pr-2 align-top">
                                    <div x-text="item.product_name_snapshot" class="font-bold"></div>
                                    <div x-show="item.notes" x-text="'- ' + item.notes" class="text-[10px] text-gray-600"></div>
                                </td>
                                <td class="py-1 text-center align-top" x-text="item.quantity"></td>
                                <td class="py-1 text-right align-top" x-text="formatPrice(item.price * item.quantity)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <div class="border-t border-dashed border-gray-400 pt-3 space-y-1 text-xs">
                    <div class="flex justify-between"><span>Subtotal:</span> <span x-text="formatPrice(lastOrder?.subtotal || 0)"></span></div>
                    <div class="flex justify-between text-gray-600" x-show="lastOrder?.discount > 0"><span>Discount:</span> <span x-text="'-' + formatPrice(lastOrder?.discount || 0)"></span></div>
                    <div class="flex justify-between text-gray-600"><span>Tax (14%):</span> <span x-text="formatPrice(lastOrder?.tax || 0)"></span></div>
                    <div class="flex justify-between font-bold text-base mt-2 pt-2 border-t border-black">
                        <span>Total:</span> <span x-text="formatPrice(lastOrder?.total || 0)"></span>
                    </div>
                </div>

                <div class="text-center mt-8 text-xs font-bold">
                    <p>THANK YOU FOR YOUR VISIT!</p>
                    <p class="mt-1 font-normal opacity-70">Powered by Burger Factory OS</p>
                </div>
            </div>

            <!-- Modal Footer (No Print) -->
            <div class="bg-surface-container p-4 border-t border-outline-variant flex gap-3 print:hidden">
                <button @click="window.print()" class="flex-1 bg-primary text-on-primary py-2 rounded-lg font-bold flex items-center justify-center gap-2 hover:bg-inverse-surface transition-colors">
                    <span class="material-symbols-outlined">print</span> Print Receipt
                </button>
                <button @click="showReceipt = false; resetCart()" class="flex-1 bg-surface-variant text-on-surface py-2 rounded-lg font-bold hover:bg-surface-container-highest transition-colors">
                    New Order
                </button>
            </div>
        </div>
    </div>

    <!-- Recent Orders Modal -->
    <div x-show="showOrdersModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 backdrop-blur-sm p-4 print:hidden">
        <div class="bg-surface text-on-surface w-full max-w-2xl rounded-xl shadow-2xl flex flex-col max-h-[90vh]">
            <div class="bg-surface-container-high p-4 flex justify-between items-center border-b border-outline-variant rounded-t-xl">
                <h3 class="font-bold text-lg flex items-center gap-2"><span class="material-symbols-outlined">history</span> Today's Orders</h3>
                <button @click="showOrdersModal = false" class="text-on-surface hover:text-error"><span class="material-symbols-outlined">close</span></button>
            </div>
            
            <div class="p-4 overflow-y-auto flex-1">
                <template x-if="recentOrders.length === 0">
                    <div class="text-center py-8 text-on-surface-variant">
                        <span class="material-symbols-outlined text-4xl mb-2 opacity-50">receipt_long</span>
                        <p>No orders placed yet today.</p>
                    </div>
                </template>
                <div class="space-y-3">
                    <template x-for="order in recentOrders" :key="order.id">
                        <div class="border border-outline-variant rounded-lg p-4 bg-surface-container-lowest flex flex-col gap-3">
                            <div class="flex justify-between items-center border-b border-outline-variant pb-2">
                                <div class="font-bold text-lg">Order #<span x-text="order.id"></span></div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold px-2 py-1 rounded-full uppercase"
                                        :class="{
                                            'bg-green-100 text-green-700': order.status === 'completed',
                                            'bg-red-100 text-red-700': order.status === 'canceled',
                                            'bg-yellow-100 text-yellow-700': order.status === 'pending'
                                        }" x-text="order.status"></span>
                                    <span class="text-xs text-on-surface-variant" x-text="new Date(order.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                                </div>
                            </div>
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm"><span class="font-bold">Type:</span> <span class="uppercase" x-text="order.type"></span> <span x-show="order.table_number" x-text="'(Table ' + order.table_number + ')'"></span></p>
                                    <p class="text-sm"><span class="font-bold">Items:</span> <span x-text="order.order_items ? order.order_items.length : 0"></span></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-primary" x-text="formatPrice(order.total_amount)"></p>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 pt-2 border-t border-outline-variant" x-show="order.status !== 'canceled'">
                                <button x-show="order.table_number && !order.is_table_cleared" @click="checkoutTable(order)" class="text-sm text-green-600 hover:underline flex items-center gap-1 font-semibold">
                                    <span class="material-symbols-outlined text-[16px]">check_circle</span> Free Table
                                </button>
                                <button @click="cancelRecentOrder(order)" class="text-sm text-error hover:underline flex items-center gap-1 font-semibold">
                                    <span class="material-symbols-outlined text-[16px]">cancel</span> Cancel Order
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    @media print {
        body * { visibility: hidden; }
        #printable-receipt, #printable-receipt * { visibility: visible; }
        #printable-receipt { position: absolute; left: 0; top: 0; width: 80mm; padding: 10px; margin: 0; box-shadow: none; }
        @page { margin: 0; }
    }
</style>

<script>
function posApp() {
    return {
        categories: @json($categories ?? []),
        menuItems: @json($menuItems ?? []),
        branches: @json($branches ?? []),
        notifications: @json($notifications ?? []),
        recentOrders: @json($recentOrders ?? []),
        
        showOrdersModal: false,
        cart: [],
        activeCategory: null,
        searchQuery: '',
        showSearch: false,
        
        orderType: 'Dine-in',
        tableNumber: '',
        occupiedTables: @json($occupiedTables ?? []),
        orderId: Math.floor(Math.random() * 9000) + 1000,
        currentTime: new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}),
        
        activeBranchId: '{{ session("active_branch_id", Auth::user()->branch_id ?? 1) }}',
        isPlacingOrder: false,

        // Promo State
        promoCode: '',
        promoApplied: false,
        discountAmount: 0,
        promoMessage: '',
        isApplyingPromo: false,

        // Receipt State
        showReceipt: false,
        lastOrder: null,

        // AI specific
        showAI: false,
        aiInput: '',
        isAILoading: false,
        aiChat: [{ role: 'ai', text: 'Hello! I am your Burger Factory AI Assistant. How can I help you today?' }],

        init() {
            setInterval(() => {
                this.currentTime = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            }, 60000);
        },

        toggleSearch() {
            this.showSearch = !this.showSearch;
            if(!this.showSearch) {
                this.searchQuery = '';
            } else {
                setTimeout(() => this.$refs.searchInput.focus(), 50);
            }
        },

        getBranchName() {
            const b = this.branches.find(br => br.id == this.activeBranchId);
            return b ? b.name : 'Unknown';
        },

        getImageUrl(path) {
            if (!path) return 'https://via.placeholder.com/400?text=No+Image';
            if (path.startsWith('http')) return path;
            return '/storage/' + path;
        },

        get isLockedDown() {
            const b = this.branches.find(br => br.id == this.activeBranchId);
            return b && b.status === 'closed';
        },

        async switchBranch(id) {
            this.activeBranchId = id;
            await fetch('{{ route("cashier.branch.switch") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ branch_id: id })
            });
            window.location.reload();
        },

        async markNotificationRead(id) {
            this.notifications = this.notifications.filter(n => n.id !== id);
            await fetch('/pos/notifications/' + id + '/read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });
        },

        toggleAI() {
            this.showAI = !this.showAI;
        },

        async sendAIMessage() {
            if(!this.aiInput.trim()) return;
            this.aiChat.push({ role: 'user', text: this.aiInput });
            const query = this.aiInput;
            this.aiInput = '';
            this.isAILoading = true;
            
            try {
                const response = await fetch('{{ route("cashier.chat") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: query })
                });
                
                const data = await response.json();
                this.aiChat.push({ role: 'ai', text: data.reply });
            } catch (error) {
                this.aiChat.push({ role: 'ai', text: "Sorry, I couldn't connect to the server." });
            } finally {
                this.isAILoading = false;
            }
        },

        filteredItems() {
            return this.menuItems.filter(item => {
                const matchesCategory = this.activeCategory === null || item.category_id === this.activeCategory;
                const matchesSearch = item.name.toLowerCase().includes(this.searchQuery.toLowerCase());
                return matchesCategory && matchesSearch;
            });
        },

        addToCart(item) {
            const existing = this.cart.find(i => i.id === item.id);
            if (existing) {
                existing.quantity++;
            } else {
                this.cart.push({ ...item, quantity: 1, notes: '' });
            }
        },

        increaseQuantity(item) {
            item.quantity++;
        },

        decreaseQuantity(item) {
            if (item.quantity > 1) {
                item.quantity--;
            } else {
                this.removeFromCart(item);
            }
        },

        removeFromCart(item) {
            this.cart = this.cart.filter(i => i.id !== item.id);
        },

        editNotes(item) {
            const note = prompt("Add notes for " + item.name, item.notes);
            if (note !== null) {
                item.notes = note;
            }
        },

        get subtotal() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },

        get tax() {
            return (this.subtotal - this.discountAmount) * 0.14; // 14% tax
        },

        get total() {
            return (this.subtotal - this.discountAmount) + this.tax;
        },

        async applyPromo() {
            if(!this.promoCode || this.cart.length === 0) return;
            this.isApplyingPromo = true;
            this.promoMessage = '';

            try {
                const response = await fetch('{{ route("cashier.promo.verify") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ code: this.promoCode, subtotal: this.subtotal })
                });

                const data = await response.json();
                if (data.success) {
                    this.discountAmount = data.discount;
                    this.promoApplied = true;
                    this.promoMessage = data.message;
                } else {
                    this.promoMessage = data.message;
                    this.promoApplied = false;
                    this.discountAmount = 0;
                }
            } catch(e) {
                this.promoMessage = 'Network error checking promo code.';
            } finally {
                this.isApplyingPromo = false;
            }
        },

        removePromo() {
            this.promoCode = '';
            this.promoApplied = false;
            this.discountAmount = 0;
            this.promoMessage = '';
        },

        resetCart() {
            this.cart = [];
            this.tableNumber = '';
            this.orderType = 'Dine-in';
            this.removePromo();
            this.orderId = Math.floor(Math.random() * 9000) + 1000;
        },

        formatPrice(value) {
            const symbol = '{{ \App\Models\Setting::getCurrencySymbol() }}';
            return symbol + parseFloat(value).toFixed(2);
        },

        cancelOrder() {
            if (confirm("Are you sure you want to cancel the current order?")) {
                this.resetCart();
            }
        },

        async checkoutTable(order) {
            if (confirm("Are you sure you want to mark Table " + order.table_number + " as empty/free?")) {
                try {
                    const response = await fetch('{{ route("cashier.table.checkout") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ table_number: order.table_number.toString() })
                    });
                    const data = await response.json();
                    if (data.success) {
                        this.occupiedTables = this.occupiedTables.filter(t => t !== order.table_number.toString());
                        order.is_table_cleared = true;
                    } else {
                        alert(data.message || 'Error freeing table.');
                    }
                } catch(e) {
                    alert('Network error.');
                }
            }
        },

        async placeOrder() {
            if (this.cart.length === 0) return;
            if (this.orderType === 'Dine-in' && !this.tableNumber) return;

            this.isPlacingOrder = true;

            const payload = {
                order_type: this.orderType,
                table_number: this.tableNumber ? this.tableNumber.toString() : null,
                promo_code: this.promoApplied ? this.promoCode : null,
                items: this.cart.map(item => ({
                    id: item.id,
                    quantity: item.quantity,
                    notes: item.notes
                }))
            };

            try {
                const response = await fetch('{{ route("cashier.order.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (data.success) {
                    this.lastOrder = data.order;
                    this.showReceipt = true;
                    // Add table to occupied if it was dine-in
                    if(this.orderType === 'Dine-in' && this.tableNumber) {
                        this.occupiedTables.push(this.tableNumber.toString());
                    }
                    // Format for recent orders list and add it immediately
                    let newOrder = data.order;
                    newOrder.order_items = data.order.items || [];
                    newOrder.status = 'completed'; // Local state initially
                    this.recentOrders.unshift(newOrder);
                } else {
                    alert(data.message || 'Error placing order');
                }
            } catch (error) {
                alert('A network error occurred while placing the order.');
            } finally {
                this.isPlacingOrder = false;
            }
        },
        async cancelRecentOrder(order) {
            if (confirm(`Are you sure you want to cancel Order #${order.id}? This will remove it from the total revenue.`)) {
                try {
                    const response = await fetch(`/pos/orders/${order.id}/cancel`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    });
                    const data = await response.json();
                    if (data.success) {
                        order.status = 'canceled';
                        if (order.table_number) {
                            this.occupiedTables = this.occupiedTables.filter(t => t !== order.table_number.toString());
                        }
                        alert(`Order #${order.id} has been canceled.`);
                    } else {
                        alert(data.message || 'Error canceling order.');
                    }
                } catch(e) {
                    alert('Network error.');
                }
            }
        }
    }
}
</script>
</body>
</html>
