<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Report city issues like potholes, broken streetlights, and trash in our community. Help make our city better!">
    
    <title>{{ config('app.name', 'MyCity Reports') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Map Library (Leaflet) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .stat-card {
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .issue-type-card {
            border-left: 4px solid;
            transition: all 0.3s ease;
        }
        .issue-type-card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .pothole { border-left-color: #f59e0b; }
        .streetlight { border-left-color: #fbbf24; }
        .trash { border-left-color: #10b981; }
        .graffiti { border-left-color: #8b5cf6; }
        .drainage { border-left-color: #3b82f6; }
        .how-it-works-step {
            position: relative;
            padding-left: 3rem;
        }
        .how-it-works-step:before {
            content: counter(step);
            counter-increment: step;
            position: absolute;
            left: 0;
            top: 0;
            width: 2.5rem;
            height: 2.5rem;
            background: #3b82f6;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        #map {
            height: 500px;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .report-count {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #633f88ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-report {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 9999px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-report:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <svg class="h-8 w-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                        </svg>
                        <span class="ml-2 text-xl font-bold text-gray-800">{{ config('app.name', 'MyCity Reports') }}</span>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                        <a href="#how-it-works" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium">How It Works</a>
                        <a href="#recent-reports" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium">Recent Reports</a>
                        <a href="#stats" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium">Statistics</a>
                        @auth
                            <a href="{{ route('reports.dashboard') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium">Dashboard</a>
                        @endauth
                    </div>
                </div>
                <div class="flex items-center">
                    <a href="{{ route('reports.create') }}" class="btn-report">
                        Report an Issue
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-gradient text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-6">
                    Help Improve Our City
                </h1>
                <p class="text-xl sm:text-2xl mb-8 max-w-3xl mx-auto opacity-90">
                    Report issues in your neighborhood. Together we can make {{ config('app.city_name', 'our city') }} a better place to live.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('reports.create') }}" class="btn-report bg-white text-blue-600 hover:text-blue-700">
                        📍 Report an Issue Now
                    </a>
                    <a href="#map" class="bg-white/20 text-white px-6 py-3 rounded-full font-semibold hover:bg-white/30 transition">
                        🗺️ View Issues on Map
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Quick Stats -->
    <section id="stats" class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">City Issues at a Glance</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                @php
                    $stats = [
                        'total' => App\Models\Report::count(),
                        'pending' => App\Models\Report::where('status', 'pending')->count(),
                        'resolved' => App\Models\Report::where('status', 'resolved')->count(),
                        'today' => App\Models\Report::whereDate('created_at', today())->count(),
                    ];
                @endphp
                
                <div class="stat-card bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-xl text-center">
                    <div class="report-count">{{ $stats['total'] }}</div>
                    <h3 class="text-lg font-semibold text-gray-700">Total Reports</h3>
                    <p class="text-gray-600">Issues reported by citizens</p>
                </div>
                
                <div class="stat-card bg-gradient-to-br from-yellow-50 to-yellow-100 p-6 rounded-xl text-center">
                    <div class="report-count">{{ $stats['pending'] }}</div>
                    <h3 class="text-lg font-semibold text-gray-700">Pending</h3>
                    <p class="text-gray-600">Awaiting action</p>
                </div>
                
                <div class="stat-card bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-xl text-center">
                    <div class="report-count">{{ $stats['resolved'] }}</div>
                    <h3 class="text-lg font-semibold text-gray-700">Resolved</h3>
                    <p class="text-gray-600">Issues fixed</p>
                </div>
                
                <div class="stat-card bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-xl text-center">
                    <div class="report-count">{{ $stats['today'] }}</div>
                    <h3 class="text-lg font-semibold text-gray-700">Today</h3>
                    <p class="text-gray-600">New reports today</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Map -->
    <section id="map-section" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Issues in Your Neighborhood</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Click on markers to see details about reported issues in different areas</p>
            </div>
            
            <div id="map" class="mb-8"></div>
            
            <div class="text-center">
                <a href=" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold">
                    View Full Screen Map
                    <svg class="w-5 h-5 ml-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">How It Works</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <div class="how-it-works-step p-6 bg-blue-50 rounded-xl">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">1. Find an Issue</h3>
                    <p class="text-gray-600">Spot a problem in your neighborhood - potholes, broken streetlights, trash accumulation, or other issues.</p>
                </div>
                
                <div class="how-it-works-step p-6 bg-green-50 rounded-xl">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">2. Report It</h3>
                    <p class="text-gray-600">Take a photo, mark the location on the map, and provide details about the issue.</p>
                </div>
                
                <div class="how-it-works-step p-6 bg-purple-50 rounded-xl">
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">3. Track Progress</h3>
                    <p class="text-gray-600">Get updates as city officials review and work on fixing the reported issue.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Common Issue Types -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Common Issues You Can Report</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['icon' => '🕳️', 'type' => 'pothole', 'title' => 'Potholes & Road Damage', 'color' => 'pothole'],
                    ['icon' => '💡', 'type' => 'streetlight', 'title' => 'Street Light Issues', 'color' => 'streetlight'],
                    ['icon' => '🗑️', 'type' => 'trash', 'title' => 'Trash & Litter', 'color' => 'trash'],
                    ['icon' => '🎨', 'type' => 'graffiti', 'title' => 'Graffiti & Vandalism', 'color' => 'graffiti'],
                    ['icon' => '💧', 'type' => 'drainage', 'title' => 'Drainage Problems', 'color' => 'drainage'],
                    ['icon' => '🚶', 'type' => 'sidewalk', 'title' => 'Sidewalk Damage', 'color' => 'sidewalk'],
                ] as $issue)
                <div class="issue-type-card {{ $issue['color'] }} bg-white p-6 rounded-lg shadow-sm hover:shadow-md">
                    <div class="flex items-start mb-4">
                        <span class="text-3xl mr-4">{{ $issue['icon'] }}</span>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ $issue['title'] }}</h3>
                            <p class="text-gray-600 text-sm mt-1">
                                @switch($issue['type'])
                                    @case('pothole')
                                        Report dangerous potholes, road cracks, and pavement damage
                                        @break
                                    @case('streetlight')
                                        Report broken, flickering, or missing street lights
                                        @break
                                    @case('trash')
                                        Report overflowing bins, illegal dumping, or litter
                                        @break
                                    @case('graffiti')
                                        Report vandalism, graffiti on public property
                                        @break
                                    @case('drainage')
                                        Report clogged drains, flooding, or water issues
                                        @break
                                    @case('sidewalk')
                                        Report broken sidewalks, trip hazards
                                        @break
                                @endswitch
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('reports.create') }}?type={{ $issue['type'] }}" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800">
                        Report this issue
                        <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Recent Reports -->
    <section id="recent-reports" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Recently Reported Issues</h2>
                <a href="{{ route('reports.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                    View All Reports
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach(App\Models\Report::latest()->take(6)->get() as $report)
                <div class="bg-gray-50 rounded-lg overflow-hidden border border-gray-200 hover:shadow-md transition">
                    @if($report->photo)
                    <img src="{{ asset('storage/' . $report->photo) }}" alt="{{ $report->title }}" class="w-full h-48 object-cover">
                    @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-400">No photo</span>
                    </div>
                    @endif
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                @if($report->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($report->status === 'in_progress') bg-blue-100 text-blue-800
                                @elseif($report->status === 'resolved') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                            </span>
                            <span class="text-sm text-gray-500">{{ $report->created_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $report->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($report->description, 100) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">
                                {{ ucfirst($report->type) }}
                            </span>
                            <a href="{{ route('reports.show', $report) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            @if(App\Models\Report::count() === 0)
            <div class="text-center py-12">
                <div class="text-5xl mb-4">📝</div>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No reports yet</h3>
                <p class="text-gray-600 mb-6">Be the first to report an issue in our city!</p>
                <a href="{{ route('reports.create') }}" class="btn-report">
                    Report Your First Issue
                </a>
            </div>
            @endif
        </div>
    </section>


    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <svg class="h-8 w-8 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                        </svg>
                        <span class="ml-2 text-xl font-bold">{{ config('app.name', 'MyCity Reports') }}</span>
                    </div>
                    <p class="text-gray-400">A citizen-powered platform for reporting city issues and improving our community.</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('reports.create') }}" class="text-gray-400 hover:text-white">Report an Issue</a></li>
                        <li><a class="text-gray-400 hover:text-white">View Map</a></li>
                        <li><a href="{{ route('reports.index') }}" class="text-gray-400 hover:text-white">All Reports</a></li>
                        <li><a href="#how-it-works" class="text-gray-400 hover:text-white">How It Works</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Support</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">FAQ</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Contact City Officials</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Terms of Service</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            {{ config('app.city_name', 'Your City') }}
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                            reports@{{ strtolower(str_replace(' ', '', config('app.city_name', 'mycity'))) }}.gov
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} {{ config('app.name', 'MyCity Reports') }}. A civic engagement platform.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Interactive Map -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize map
            const map = L.map('map').setView([
                {{ config('app.city_center_lat', 34.0522) }},
                {{ config('app.city_center_lng', -118.2437) }}
            ], 12);
            
            // Add tile layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Define marker icons by issue type
            const iconColors = {
                pothole: '#f59e0b',
                streetlight: '#fbbf24',
                trash: '#10b981',
                graffiti: '#8b5cf6',
                drainage: '#3b82f6',
                sidewalk: '#6b7280',
                other: '#9ca3af'
            };
            
            // Custom marker function
            function createCustomIcon(type) {
                return L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="background-color: ${iconColors[type] || '#9ca3af'}; 
                           width: 24px; height: 24px; border-radius: 50%; border: 2px solid white;
                           box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>`,
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });
            }
            
            // Add markers from server (you could fetch via AJAX for better performance)
            @foreach(App\Models\Report::where('status', '!=', 'rejected')->take(50)->get() as $report)
                var marker = L.marker([{{ $report->latitude }}, {{ $report->longitude }}], {
                    icon: createCustomIcon('{{ $report->type }}')
                }).addTo(map);
                
                marker.bindPopup(`
                    <div style="min-width: 200px;">
                        <strong>{{ $report->title }}</strong><br>
                        <small class="text-gray-600">{{ ucfirst($report->type) }}</small><br>
                        <p class="text-sm mt-1">{{ Str::limit($report->description, 80) }}</p>
                        <div class="mt-2">
                            <a href="{{ route('reports.show', $report) }}" 
                               class="inline-block text-sm bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                                View Details
                            </a>
                        </div>
                    </div>
                `);
            @endforeach
            
            // If no reports, show message
            @if(App\Models\Report::count() === 0)
                map.setView([34.0522, -118.2437], 10);
                L.popup()
                    .setLatLng(map.getCenter())
                    .setContent('No reports yet. Be the first to report an issue!')
                    .openOn(map);
            @endif
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>