import React, { useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { type SharedData } from '@/types';
import { Button } from '@/components/ui/button';

interface Business {
    id: number;
    name: string;
    description: string | null;
    address: string | null;
    phone: string | null;
    services: Service[];
    staff: Staff[];
}

interface Service {
    id: number;
    name: string;
    description: string | null;
    duration: number;
    price: number;
    category: string | null;
    is_virtual: boolean;
}

interface Staff {
    id: number;
    position: string | null;
    user: {
        id: number;
        name: string;
    };
}

interface Appointment {
    id: number;
    start_time: string;
    status: string;
    business: {
        name: string;
    };
    service: {
        name: string;
    };
    staff: {
        user: {
            name: string;
        };
    };
}

interface Props {
    businesses: Business[];
    recentAppointments: Appointment[];
    [key: string]: unknown;
}

export default function AppointmentBooking({ businesses, recentAppointments }: Props) {
    const { auth } = usePage<SharedData>().props;
    const [selectedCategory, setSelectedCategory] = useState<string | null>(null);

    // Get all unique categories
    const categories = Array.from(new Set(
        businesses.flatMap(business => 
            business.services.map(service => service.category).filter(Boolean)
        )
    ));

    const filteredServices = businesses.flatMap(business =>
        business.services
            .filter(service => !selectedCategory || service.category === selectedCategory)
            .map(service => ({ ...service, business }))
    );

    const handleBookService = (business: Business, service: Service) => {
        if (!auth.user) {
            router.get(route('login'));
            return;
        }
        router.get(route('booking.show', [business.id, service.id]));
    };

    const formatPrice = (price: number) => {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
        }).format(price);
    };

    const formatDuration = (minutes: number) => {
        if (minutes < 60) return `${minutes}min`;
        const hours = Math.floor(minutes / 60);
        const mins = minutes % 60;
        return mins > 0 ? `${hours}h ${mins}min` : `${hours}h`;
    };

    return (
        <>
            <Head title="Book Your Appointment">
                <link rel="preconnect" href="https://fonts.bunny.net" />
                <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
            </Head>
            
            <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800">
                {/* Header */}
                <header className="bg-white/80 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-50 dark:bg-gray-900/80 dark:border-gray-700/50">
                    <div className="container mx-auto px-4 py-4 flex items-center justify-between">
                        <div className="flex items-center space-x-3">
                            <div className="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <span className="text-white font-bold text-lg">📅</span>
                            </div>
                            <h1 className="text-xl font-bold text-gray-900 dark:text-white">BookingPro</h1>
                        </div>
                        
                        <nav className="flex items-center space-x-4">
                            {auth.user ? (
                                <>
                                    <Link
                                        href={route('dashboard')}
                                        className="px-4 py-2 text-gray-700 hover:text-indigo-600 transition-colors dark:text-gray-300 dark:hover:text-indigo-400"
                                    >
                                        Dashboard
                                    </Link>
                                    <div className="flex items-center space-x-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-full px-4 py-2">
                                        <div className="w-6 h-6 bg-indigo-500 rounded-full flex items-center justify-center">
                                            <span className="text-white text-xs font-medium">
                                                {auth.user.name.charAt(0).toUpperCase()}
                                            </span>
                                        </div>
                                        <span className="text-sm font-medium text-indigo-700 dark:text-indigo-300">
                                            {auth.user.name}
                                        </span>
                                    </div>
                                </>
                            ) : (
                                <>
                                    <Link
                                        href={route('login')}
                                        className="px-4 py-2 text-gray-700 hover:text-indigo-600 transition-colors dark:text-gray-300 dark:hover:text-indigo-400"
                                    >
                                        Log in
                                    </Link>
                                    <Button asChild>
                                        <Link href={route('register')}>
                                            Get Started
                                        </Link>
                                    </Button>
                                </>
                            )}
                        </nav>
                    </div>
                </header>

                {/* Hero Section */}
                <section className="py-20 px-4">
                    <div className="container mx-auto text-center">
                        <h1 className="text-5xl md:text-6xl font-bold text-gray-900 mb-6 dark:text-white">
                            Book Your Perfect
                            <span className="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600"> Appointment</span>
                        </h1>
                        <p className="text-xl text-gray-600 mb-8 max-w-2xl mx-auto dark:text-gray-300">
                            🎯 Find the best services near you • 👨‍⚕️ Choose your preferred staff • 💳 Secure online payments • ⏰ Real-time availability
                        </p>
                        <div className="flex flex-wrap justify-center gap-4">
                            <Button size="lg" className="text-lg px-8 py-4">
                                🚀 Start Booking Now
                            </Button>
                            <Button variant="outline" size="lg" className="text-lg px-8 py-4">
                                📱 Download App
                            </Button>
                        </div>
                    </div>
                </section>

                {/* Recent Appointments for logged in users */}
                {auth.user && recentAppointments.length > 0 && (
                    <section className="py-12 px-4">
                        <div className="container mx-auto">
                            <h2 className="text-2xl font-bold text-gray-900 mb-6 dark:text-white">
                                📋 Your Recent Appointments
                            </h2>
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                {recentAppointments.map((appointment) => (
                                    <div key={appointment.id} className="bg-white rounded-lg shadow-md p-4 border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                                        <div className="flex items-center justify-between mb-2">
                                            <h3 className="font-semibold text-gray-900 dark:text-white">
                                                {appointment.service.name}
                                            </h3>
                                            <span className={`px-2 py-1 rounded-full text-xs font-medium ${
                                                appointment.status === 'confirmed' 
                                                    ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                                    : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200'
                                            }`}>
                                                {appointment.status}
                                            </span>
                                        </div>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">
                                            📍 {appointment.business.name}
                                        </p>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">
                                            👨‍⚕️ {appointment.staff.user.name}
                                        </p>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">
                                            🕐 {new Date(appointment.start_time).toLocaleDateString()} at {new Date(appointment.start_time).toLocaleTimeString()}
                                        </p>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </section>
                )}

                {/* Services Section */}
                <section className="py-16 px-4 bg-white/50 dark:bg-gray-800/50">
                    <div className="container mx-auto">
                        <h2 className="text-3xl font-bold text-gray-900 mb-8 text-center dark:text-white">
                            🎯 Popular Services
                        </h2>

                        {/* Category Filter */}
                        <div className="flex flex-wrap justify-center gap-2 mb-8">
                            <button
                                onClick={() => setSelectedCategory(null)}
                                className={`px-4 py-2 rounded-full text-sm font-medium transition-colors ${
                                    selectedCategory === null
                                        ? 'bg-indigo-600 text-white'
                                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
                                }`}
                            >
                                All Services
                            </button>
                            {categories.map((category) => (
                                <button
                                    key={category}
                                    onClick={() => setSelectedCategory(category)}
                                    className={`px-4 py-2 rounded-full text-sm font-medium transition-colors ${
                                        selectedCategory === category
                                            ? 'bg-indigo-600 text-white'
                                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
                                    }`}
                                >
                                    {category}
                                </button>
                            ))}
                        </div>

                        {/* Services Grid */}
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            {filteredServices.map((serviceWithBusiness) => (
                                <div
                                    key={`${serviceWithBusiness.business.id}-${serviceWithBusiness.id}`}
                                    className="bg-white rounded-xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-shadow dark:bg-gray-800 dark:border-gray-700"
                                >
                                    <div className="flex items-start justify-between mb-4">
                                        <div>
                                            <h3 className="text-lg font-semibold text-gray-900 mb-1 dark:text-white">
                                                {serviceWithBusiness.name}
                                            </h3>
                                            <p className="text-sm text-indigo-600 dark:text-indigo-400">
                                                📍 {serviceWithBusiness.business.name}
                                            </p>
                                        </div>
                                        {serviceWithBusiness.is_virtual && (
                                            <span className="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs font-medium dark:bg-purple-900 dark:text-purple-200">
                                                💻 Virtual
                                            </span>
                                        )}
                                    </div>

                                    {serviceWithBusiness.description && (
                                        <p className="text-gray-600 text-sm mb-4 dark:text-gray-400">
                                            {serviceWithBusiness.description}
                                        </p>
                                    )}

                                    <div className="flex items-center justify-between mb-4">
                                        <div className="flex items-center space-x-4">
                                            <span className="text-lg font-bold text-gray-900 dark:text-white">
                                                {formatPrice(serviceWithBusiness.price)}
                                            </span>
                                            <span className="text-sm text-gray-600 dark:text-gray-400">
                                                🕐 {formatDuration(serviceWithBusiness.duration)}
                                            </span>
                                        </div>
                                    </div>

                                    <Button 
                                        onClick={() => handleBookService(serviceWithBusiness.business, serviceWithBusiness)}
                                        className="w-full"
                                    >
                                        📅 Book Now
                                    </Button>
                                </div>
                            ))}
                        </div>

                        {filteredServices.length === 0 && (
                            <div className="text-center py-12">
                                <p className="text-gray-600 text-lg dark:text-gray-400">
                                    🔍 No services found in this category. Try selecting a different category or check back later.
                                </p>
                            </div>
                        )}
                    </div>
                </section>

                {/* Features Section */}
                <section className="py-16 px-4">
                    <div className="container mx-auto text-center">
                        <h2 className="text-3xl font-bold text-gray-900 mb-12 dark:text-white">
                            ✨ Why Choose BookingPro?
                        </h2>
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                            <div className="bg-white rounded-lg p-6 shadow-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                                <div className="text-4xl mb-4">🎯</div>
                                <h3 className="text-xl font-semibold mb-2 text-gray-900 dark:text-white">Smart Booking</h3>
                                <p className="text-gray-600 dark:text-gray-400">Real-time availability and instant confirmations</p>
                            </div>
                            <div className="bg-white rounded-lg p-6 shadow-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                                <div className="text-4xl mb-4">🔒</div>
                                <h3 className="text-xl font-semibold mb-2 text-gray-900 dark:text-white">Secure Payments</h3>
                                <p className="text-gray-600 dark:text-gray-400">Multiple payment options with enterprise security</p>
                            </div>
                            <div className="bg-white rounded-lg p-6 shadow-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                                <div className="text-4xl mb-4">🎁</div>
                                <h3 className="text-xl font-semibold mb-2 text-gray-900 dark:text-white">Loyalty Rewards</h3>
                                <p className="text-gray-600 dark:text-gray-400">Earn points and unlock exclusive discounts</p>
                            </div>
                            <div className="bg-white rounded-lg p-6 shadow-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                                <div className="text-4xl mb-4">📱</div>
                                <h3 className="text-xl font-semibold mb-2 text-gray-900 dark:text-white">Multi-Platform</h3>
                                <p className="text-gray-600 dark:text-gray-400">Book anywhere - web, iOS, or Android</p>
                            </div>
                        </div>
                    </div>
                </section>

                {/* CTA Section */}
                <section className="py-16 px-4 bg-gradient-to-r from-indigo-600 to-purple-600">
                    <div className="container mx-auto text-center">
                        <h2 className="text-3xl font-bold text-white mb-4">
                            Ready to Get Started? 🚀
                        </h2>
                        <p className="text-xl text-indigo-100 mb-8">
                            Join thousands of satisfied customers booking their perfect appointments
                        </p>
                        <div className="flex flex-wrap justify-center gap-4">
                            {!auth.user && (
                                <>
                                    <Button size="lg" variant="secondary" asChild>
                                        <Link href={route('register')}>
                                            Create Account
                                        </Link>
                                    </Button>
                                    <Button size="lg" variant="outline" className="bg-white/10 border-white/30 text-white hover:bg-white/20" asChild>
                                        <Link href={route('login')}>
                                            Sign In
                                        </Link>
                                    </Button>
                                </>
                            )}
                        </div>
                    </div>
                </section>

                {/* Footer */}
                <footer className="bg-gray-900 text-white py-12 px-4">
                    <div className="container mx-auto">
                        <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
                            <div>
                                <div className="flex items-center space-x-2 mb-4">
                                    <div className="w-6 h-6 bg-indigo-600 rounded-lg flex items-center justify-center">
                                        <span className="text-white font-bold">📅</span>
                                    </div>
                                    <span className="font-bold text-lg">BookingPro</span>
                                </div>
                                <p className="text-gray-400 text-sm">
                                    The easiest way to book appointments with trusted professionals.
                                </p>
                            </div>
                            <div>
                                <h4 className="font-semibold mb-4">For Customers</h4>
                                <ul className="space-y-2 text-sm text-gray-400">
                                    <li>Book Appointments</li>
                                    <li>Manage Bookings</li>
                                    <li>Loyalty Rewards</li>
                                    <li>Payment History</li>
                                </ul>
                            </div>
                            <div>
                                <h4 className="font-semibold mb-4">For Businesses</h4>
                                <ul className="space-y-2 text-sm text-gray-400">
                                    <li>Business Dashboard</li>
                                    <li>Staff Management</li>
                                    <li>Analytics & Reports</li>
                                    <li>Payment Processing</li>
                                </ul>
                            </div>
                            <div>
                                <h4 className="font-semibold mb-4">Support</h4>
                                <ul className="space-y-2 text-sm text-gray-400">
                                    <li>Help Center</li>
                                    <li>Contact Us</li>
                                    <li>Privacy Policy</li>
                                    <li>Terms of Service</li>
                                </ul>
                            </div>
                        </div>
                        <div className="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
                            <p>&copy; 2024 BookingPro. Built with ❤️ for seamless appointment booking.</p>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}