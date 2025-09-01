import React, { useState } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import { Button } from '@/components/ui/button';

interface Business {
    id: number;
    name: string;
    description: string | null;
    address: string | null;
    phone: string | null;
    business_hours: Record<string, string[] | null>;
}

interface Service {
    id: number;
    name: string;
    description: string | null;
    duration: number;
    price: number;
    requires_deposit: boolean;
    deposit_amount: number | null;
    is_virtual: boolean;
}

interface Staff {
    id: number;
    position: string | null;
    bio: string | null;
    user: {
        id: number;
        name: string;
    };
}

interface Props {
    business: Business;
    service: Service;
    availableStaff: Staff[];
    [key: string]: unknown;
}

export default function ServiceBooking({ business, service, availableStaff }: Props) {
    const [selectedStaff, setSelectedStaff] = useState<number | null>(null);
    const [selectedDate, setSelectedDate] = useState<string>('');
    const [selectedTime, setSelectedTime] = useState<string>('');

    const { data, setData, post, processing, errors } = useForm({
        business_id: business.id,
        service_id: service.id,
        staff_id: null as number | null,
        start_time: '',
        notes: '',
    });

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

    const generateTimeSlots = () => {
        const slots = [];
        const start = 9; // 9 AM
        const end = 17; // 5 PM
        
        for (let hour = start; hour < end; hour++) {
            for (let minute = 0; minute < 60; minute += 30) {
                const timeString = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
                slots.push(timeString);
            }
        }
        return slots;
    };

    const handleBooking = (e: React.FormEvent) => {
        e.preventDefault();
        
        if (!selectedStaff || !selectedDate || !selectedTime) {
            return;
        }

        const startDateTime = `${selectedDate}T${selectedTime}:00`;

        setData('staff_id', selectedStaff);
        setData('start_time', startDateTime);
        
        post(route('appointments.store'));
    };

    const timeSlots = generateTimeSlots();
    const minDate = new Date().toISOString().split('T')[0];
    const maxDate = new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];

    return (
        <>
            <Head title={`Book ${service.name}`} />
            
            <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800">
                {/* Header */}
                <header className="bg-white/80 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-50 dark:bg-gray-900/80 dark:border-gray-700/50">
                    <div className="container mx-auto px-4 py-4 flex items-center justify-between">
                        <Link href={route('home')} className="flex items-center space-x-3">
                            <div className="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <span className="text-white font-bold text-lg">📅</span>
                            </div>
                            <h1 className="text-xl font-bold text-gray-900 dark:text-white">BookingPro</h1>
                        </Link>
                        
                        <Link href={route('home')} className="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                            ← Back to Services
                        </Link>
                    </div>
                </header>

                <div className="container mx-auto px-4 py-12">
                    <div className="max-w-4xl mx-auto">
                        {/* Service Header */}
                        <div className="bg-white rounded-xl shadow-lg border border-gray-200 p-8 mb-8 dark:bg-gray-800 dark:border-gray-700">
                            <div className="flex items-start justify-between mb-6">
                                <div>
                                    <h1 className="text-3xl font-bold text-gray-900 mb-2 dark:text-white">
                                        {service.name}
                                    </h1>
                                    <p className="text-lg text-indigo-600 dark:text-indigo-400">
                                        📍 {business.name}
                                    </p>
                                </div>
                                {service.is_virtual && (
                                    <span className="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium dark:bg-purple-900 dark:text-purple-200">
                                        💻 Virtual Service
                                    </span>
                                )}
                            </div>

                            {service.description && (
                                <p className="text-gray-600 mb-6 dark:text-gray-400">
                                    {service.description}
                                </p>
                            )}

                            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div className="flex items-center space-x-3">
                                    <div className="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center dark:bg-green-900">
                                        <span className="text-green-600 text-xl dark:text-green-300">💰</span>
                                    </div>
                                    <div>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">Price</p>
                                        <p className="font-semibold text-lg text-gray-900 dark:text-white">
                                            {formatPrice(service.price)}
                                        </p>
                                    </div>
                                </div>
                                
                                <div className="flex items-center space-x-3">
                                    <div className="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center dark:bg-blue-900">
                                        <span className="text-blue-600 text-xl dark:text-blue-300">🕐</span>
                                    </div>
                                    <div>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">Duration</p>
                                        <p className="font-semibold text-lg text-gray-900 dark:text-white">
                                            {formatDuration(service.duration)}
                                        </p>
                                    </div>
                                </div>

                                {service.requires_deposit && service.deposit_amount && (
                                    <div className="flex items-center space-x-3">
                                        <div className="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center dark:bg-orange-900">
                                            <span className="text-orange-600 text-xl dark:text-orange-300">🏛️</span>
                                        </div>
                                        <div>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">Deposit Required</p>
                                            <p className="font-semibold text-lg text-gray-900 dark:text-white">
                                                {formatPrice(service.deposit_amount)}
                                            </p>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>

                        {/* Booking Form */}
                        <div className="bg-white rounded-xl shadow-lg border border-gray-200 p-8 dark:bg-gray-800 dark:border-gray-700">
                            <h2 className="text-2xl font-bold text-gray-900 mb-6 dark:text-white">
                                📅 Book Your Appointment
                            </h2>

                            <form onSubmit={handleBooking} className="space-y-8">
                                {/* Staff Selection */}
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-4 dark:text-gray-300">
                                        👨‍⚕️ Choose Your Preferred Staff Member
                                    </label>
                                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        {availableStaff.map((staff) => (
                                            <div
                                                key={staff.id}
                                                className={`border-2 rounded-lg p-4 cursor-pointer transition-colors ${
                                                    selectedStaff === staff.id
                                                        ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/20 dark:border-indigo-400'
                                                        : 'border-gray-200 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600'
                                                }`}
                                                onClick={() => setSelectedStaff(staff.id)}
                                            >
                                                <div className="flex items-center space-x-3">
                                                    <div className="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center">
                                                        <span className="text-white font-bold text-lg">
                                                            {staff.user.name.charAt(0)}
                                                        </span>
                                                    </div>
                                                    <div className="flex-1">
                                                        <h3 className="font-semibold text-gray-900 dark:text-white">
                                                            {staff.user.name}
                                                        </h3>
                                                        {staff.position && (
                                                            <p className="text-sm text-gray-600 dark:text-gray-400">
                                                                {staff.position}
                                                            </p>
                                                        )}
                                                    </div>
                                                </div>
                                                {staff.bio && (
                                                    <p className="text-sm text-gray-600 mt-3 dark:text-gray-400">
                                                        {staff.bio}
                                                    </p>
                                                )}
                                            </div>
                                        ))}
                                    </div>
                                    {errors.staff_id && (
                                        <p className="mt-2 text-sm text-red-600">{errors.staff_id}</p>
                                    )}
                                </div>

                                {/* Date Selection */}
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2 dark:text-gray-300">
                                            📅 Select Date
                                        </label>
                                        <input
                                            type="date"
                                            min={minDate}
                                            max={maxDate}
                                            value={selectedDate}
                                            onChange={(e) => setSelectedDate(e.target.value)}
                                            className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                            required
                                        />
                                        {errors.start_time && (
                                            <p className="mt-1 text-sm text-red-600">{errors.start_time}</p>
                                        )}
                                    </div>

                                    <div>
                                        <label className="block text-sm font-medium text-gray-700 mb-2 dark:text-gray-300">
                                            🕐 Select Time
                                        </label>
                                        <select
                                            value={selectedTime}
                                            onChange={(e) => setSelectedTime(e.target.value)}
                                            className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                            required
                                        >
                                            <option value="">Choose a time</option>
                                            {timeSlots.map((time) => (
                                                <option key={time} value={time}>
                                                    {time}
                                                </option>
                                            ))}
                                        </select>
                                    </div>
                                </div>

                                {/* Notes */}
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-2 dark:text-gray-300">
                                        📝 Additional Notes (Optional)
                                    </label>
                                    <textarea
                                        value={data.notes}
                                        onChange={(e) => setData('notes', e.target.value)}
                                        rows={3}
                                        className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                        placeholder="Any special requests or information..."
                                    />
                                </div>

                                {/* Summary */}
                                {selectedStaff && selectedDate && selectedTime && (
                                    <div className="bg-gray-50 rounded-lg p-6 border border-gray-200 dark:bg-gray-700 dark:border-gray-600">
                                        <h3 className="font-semibold text-gray-900 mb-4 dark:text-white">
                                            📋 Booking Summary
                                        </h3>
                                        <div className="space-y-2 text-sm">
                                            <p className="text-gray-600 dark:text-gray-400">
                                                <span className="font-medium">Service:</span> {service.name}
                                            </p>
                                            <p className="text-gray-600 dark:text-gray-400">
                                                <span className="font-medium">Staff:</span> {availableStaff.find(s => s.id === selectedStaff)?.user.name}
                                            </p>
                                            <p className="text-gray-600 dark:text-gray-400">
                                                <span className="font-medium">Date & Time:</span> {selectedDate} at {selectedTime}
                                            </p>
                                            <p className="text-gray-600 dark:text-gray-400">
                                                <span className="font-medium">Duration:</span> {formatDuration(service.duration)}
                                            </p>
                                            <p className="text-gray-600 dark:text-gray-400">
                                                <span className="font-medium">Total:</span> {formatPrice(service.price)}
                                            </p>
                                        </div>
                                    </div>
                                )}

                                {/* Submit Button */}
                                <div className="flex justify-end space-x-4">
                                    <Button type="button" variant="outline" asChild>
                                        <Link href={route('home')}>
                                            Cancel
                                        </Link>
                                    </Button>
                                    <Button
                                        type="submit"
                                        disabled={processing || !selectedStaff || !selectedDate || !selectedTime}
                                        className="px-8"
                                    >
                                        {processing ? 'Booking...' : '🎉 Confirm Booking'}
                                    </Button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}