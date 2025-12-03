<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>RustDesk FreeConsole - Modern Console</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Livewire Styles and Scripts -->
    @livewireStyles
    <style>
        .status-active {
            background: linear-gradient(135deg, #10b981, #34d399);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(16, 185, 129, 0.3);
        }
        
        .status-blocked {
            background: linear-gradient(135deg, #ef4444, #f87171);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(239, 68, 68, 0.3);
        }
        
        .status-undefined {
            background: linear-gradient(135deg, #000000, #374151);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .connect-btn {
            background: linear-gradient(135deg, #3b82f6, #60a5fa);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.3);
        }
        
        .connect-btn:hover {
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(59, 130, 246, 0.4);
        }
        
        .console-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 2rem;
            text-align: center;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        
        .control-card {
            background: linear-gradient(135deg, #f093fb, #f5576c);
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            box-shadow: 0 10px 25px rgba(245, 87, 108, 0.3);
        }
        
        .control-btn {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            display: block;
            text-align: center;
        }
        
        .control-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .table-header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 1rem;
            font-weight: 600;
        }
        
        .modal-overlay {
            background: rgba(0, 0, 0, 0.5);
        }
        
        .modal-content {
            background: linear-gradient(135deg, #ffffff, #f8fafc);
            border-radius: 12px;
        }
        
        .expandable-content {
            background: linear-gradient(135deg, #e0e7ff, #ede9fe);
            border-radius: 0 0 12px 12px;
            padding: 1rem;
        }
        
        .data-field {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 8px;
            padding: 0.5rem;
            margin: 0.25rem 0;
        }
        
        .data-key {
            font-weight: 600;
            color: #4f46e5;
        }
        
        .data-value {
            color: #374151;
        }
        
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
            vertical-align: middle;
        }
        
        .status-active-dot {
            background: #10b981;
        }
        
        .status-blocked-dot {
            background: #ef4444;
        }
        
        .status-undefined-dot {
            background: #6b7280;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    <div class="min-h-screen">
        <main class="container mx-auto px-4 py-8">
            <!-- Header Section -->
            <div class="console-header mb-8">
                <h1 class="text-4xl font-bold mb-2">RustDesk FreeConsole</h1>
                <p class="text-xl opacity-90">Advanced Remote Desktop Management</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 w-full">
                <!-- Main Table and Control Panel are now in the component -->
                @livewire('rust-desk-console')
            </div>
        </main>
    </div>
    
    @livewireScripts
    <!-- Alpine.js for Livewire -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add ripple effect to buttons
            const buttons = document.querySelectorAll('.control-btn, .connect-btn');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Create ripple effect
                    const ripple = document.createElement('span');
                    ripple.classList.add('absolute', 'bg-white/30', 'rounded-full', 'animate-ping');
                    ripple.style.width = '100%';
                    ripple.style.height = '100%';
                    ripple.style.left = '0';
                    ripple.style.top = '0';
                    ripple.style.opacity = '0';
                    
                    this.style.position = 'relative';
                    this.style.overflow = 'hidden';
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        });
    </script>
</body>
</html>