import React from 'react';
import { Head, Link } from '@inertiajs/react';
import AppLayout from '@/components/app-layout';
import { Button } from '@/components/ui/button';
import { type BreadcrumbItem } from '@/types';

interface Appointment {
    id: number;
    start_time: string;
    end_time: string;
    status: string;
    price: number;
    total_paid: number;
    business: {
        id: number;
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
    payments: Payment[];
}

interface Payment {
    id: number;
    amount: number;
    status: string;
    type: string;
}

interface CustomerProfile {
    id: number;
    loyalty_points: number;
    total_appointments: number;
    total_spent: number;
    business: {
        name: string;
    };
}

interface Props {
    appointments: {
        data: Appointment[];
        links: Array<{
            url?: string;
            label: string;
            active: boolean;
        }>;
        meta: {
            current_page: number;
            last_page: number;
            per_page: number;
            total: number;
        };
    };
    customerProfiles: CustomerProfile[];
    loyaltyPointsTotal: number;
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function CustomerDashboard({ appointments, customerProfiles, loyaltyPointsTotal }: Props) {
    const formatPrice = (price: number) => {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
        }).format(price);
    };

    const formatDateTime = (dateTime: string) => {
        const date = new Date(dateTime);
        return {
            date: date.toLocaleDateString(),
            time: date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
        };
    };

    const getStatusColor = (status: string) => {
        const colors = {
            pending: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
            confirmed: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
            in_progress: 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
            completed: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
            cancelled: 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
        };
        return colors[status as keyof typeof colors] || 'bg-gray-100 text-gray-800';
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Customer Dashboard" />
            
            <div className="space-y-6">
                {/* Welcome Section */}
                <div className="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl p-8 text-white">
                    <div className="flex items-center justify-between">
                        <div>
                            <h1 className="text-3xl font-bold mb-2">👋 Welcome Back!</h1>
                            <p className="text-indigo-100 text-lg">
                                Manage your appointments and earn loyalty rewards
                            </p>
                        </div>
                        <Button asChild variant="secondary">
                            <Link href={route('home')}>
                                📅 Book New Appointment
                            </Link>
                        </Button>
                    </div>
                </div>

                {/* Stats Cards */}
                <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div className="bg-white rounded-lg shadow-md p-6 border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center">
                            <div className="flex-shrink-0">
                                <div className="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                                    <span className="text-white text-lg">📅</span>
                                </div>
                            </div>
                            <div className="ml-4">
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Total Appointments</p>
                                <p className="text-2xl font-bold text-gray-900 dark:text-white">
                                    {customerProfiles.reduce((sum, profile) => sum + profile.total_appointments, 0)}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div className="bg-white rounded-lg shadow-md p-6 border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center">
                            <div className="flex-shrink-0">
                                <div className="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center">
                                    <span className="text-white text-lg">💰</span>
                                </div>
                            </div>
                            <div className="ml-4">
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Total Spent</p>
                                <p className="text-2xl font-bold text-gray-900 dark:text-white">
                                    {formatPrice(customerProfiles.reduce((sum, profile) => sum + profile.total_spent, 0))}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div className="bg-white rounded-lg shadow-md p-6 border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center">
                            <div className="flex-shrink-0">
                                <div className="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center">
                                    <span className="text-white text-lg">🎁</span>
                                </div>
                            </div>
                            <div className="ml-4">
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Loyalty Points</p>
                                <p className="text-2xl font-bold text-gray-900 dark:text-white">{loyaltyPointsTotal}</p>
                            </div>
                        </div>
                    </div>

                    <div className="bg-white rounded-lg shadow-md p-6 border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                        <div className="flex items-center">
                            <div className="flex-shrink-0">
                                <div className="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                                    <span className="text-white text-lg">🏢</span>
                                </div>
                            </div>
                            <div className="ml-4">
                                <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Businesses</p>
                                <p className="text-2xl font-bold text-gray-900 dark:text-white">{customerProfiles.length}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Recent Appointments */}
                <div className="bg-white rounded-lg shadow-md border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                    <div className="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <div className="flex items-center justify-between">
                            <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
                                📋 Your Appointments
                            </h2>
                            <Button asChild variant="outline" size="sm">
                                <Link href={route('home')}>
                                    Book New
                                </Link>
                            </Button>
                        </div>
                    </div>
                    
                    <div className="p-6">
                        {appointments.data.length > 0 ? (
                            <div className="space-y-4">
                                {appointments.data.map((appointment) => {
                                    const dateTime = formatDateTime(appointment.start_time);
                                    return (
                                        <div key={appointment.id} className="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow dark:border-gray-700">
                                            <div className="flex items-start justify-between">
                                                <div className="flex-1">
                                                    <div className="flex items-center space-x-3 mb-2">
                                                        <h3 className="font-semibold text-gray-900 dark:text-white">
                                                            {appointment.service.name}
                                                        </h3>
                                                        <span className={`px-2 py-1 rounded-full text-xs font-medium ${getStatusColor(appointment.status)}`}>
                                                            {appointment.status.replace('_', ' ')}
                                                        </span>
                                                    </div>
                                                    <div className="text-sm text-gray-600 space-y-1 dark:text-gray-400">
                                                        <p>📍 {appointment.business.name}</p>
                                                        <p>👨‍⚕️ {appointment.staff.user.name}</p>
                                                        <p>📅 {dateTime.date} at {dateTime.time}</p>
                                                    </div>
                                                </div>
                                                <div className="text-right">
                                                    <p className="font-semibold text-gray-900 dark:text-white">
                                                        {formatPrice(appointment.price)}
                                                    </p>
                                                    {appointment.total_paid > 0 && (
                                                        <p className="text-sm text-green-600 dark:text-green-400">
                                                            Paid: {formatPrice(appointment.total_paid)}
                                                        </p>
                                                    )}
                                                </div>
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        ) : (
                            <div className="text-center py-8">
                                <div className="text-gray-400 text-6xl mb-4">📅</div>
                                <h3 className="text-lg font-medium text-gray-900 dark:text-white mb-2">
                                    No appointments yet
                                </h3>
                                <p className="text-gray-600 mb-4 dark:text-gray-400">
                                    Book your first appointment to get started!
                                </p>
                                <Button asChild>
                                    <Link href={route('home')}>
                                        Browse Services
                                    </Link>
                                </Button>
                            </div>
                        )}
                    </div>
                </div>

                {/* Customer Profiles */}
                {customerProfiles.length > 0 && (
                    <div className="bg-white rounded-lg shadow-md border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                        <div className="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
                                🏢 Your Business Profiles
                            </h2>
                        </div>
                        
                        <div className="p-6">
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {customerProfiles.map((profile) => (
                                    <div key={profile.id} className="border border-gray-200 rounded-lg p-4 dark:border-gray-700">
                                        <h3 className="font-semibold text-gray-900 mb-2 dark:text-white">
                                            {profile.business.name}
                                        </h3>
                                        <div className="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                                            <p>🎁 Loyalty Points: <span className="font-medium">{profile.loyalty_points}</span></p>
                                            <p>📅 Appointments: <span className="font-medium">{profile.total_appointments}</span></p>
                                            <p>💰 Total Spent: <span className="font-medium">{formatPrice(profile.total_spent)}</span></p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}