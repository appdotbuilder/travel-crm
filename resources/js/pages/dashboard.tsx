import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';

interface Stats {
    total_clients: number;
    active_clients: number;
    total_packages: number;
    active_packages: number;
    total_bookings: number;
    confirmed_bookings: number;
    pending_bookings: number;
    total_revenue: number;
    pending_payments: number;
}

interface Client {
    id: number;
    name: string;
    email: string;
    created_at: string;
    status: string;
}

interface TravelPackage {
    id: number;
    name: string;
    destination: string;
    start_date: string;
    price: number;
    available_spots: number;
    status: string;
}

interface Booking {
    id: number;
    booking_reference: string;
    booking_date: string;
    total_amount: number;
    booking_status: string;
    payment_status: string;
    client: Client;
    travel_package: TravelPackage;
}

interface Props {
    stats: Stats;
    recentBookings: Booking[];
    recentClients: Client[];
    upcomingPackages: TravelPackage[];
    [key: string]: unknown;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

export default function Dashboard({ stats, recentBookings, recentClients, upcomingPackages }: Props) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
        }).format(amount);
    };

    const formatDate = (dateString: string) => {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    };

    const getStatusColor = (status: string) => {
        const colors: Record<string, string> = {
            active: 'bg-green-100 text-green-800',
            inactive: 'bg-gray-100 text-gray-800',
            confirmed: 'bg-green-100 text-green-800',
            pending: 'bg-yellow-100 text-yellow-800',
            cancelled: 'bg-red-100 text-red-800',
            completed: 'bg-blue-100 text-blue-800',
            paid: 'bg-green-100 text-green-800',
            partial: 'bg-yellow-100 text-yellow-800',
        };
        return colors[status] || 'bg-gray-100 text-gray-800';
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Travel CRM Dashboard" />
            <div className="flex flex-1 flex-col gap-6 p-6">
                {/* Header */}
                <div className="flex justify-between items-center">
                    <div>
                        <h1 className="text-3xl font-bold text-gray-900">✈️ Travel CRM Dashboard</h1>
                        <p className="text-gray-600 mt-1">Welcome back! Here's what's happening with your travel business.</p>
                    </div>
                    <div className="flex gap-3">
                        <Link 
                            href={route('clients.create')}
                            className="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors"
                        >
                            + Add Client
                        </Link>
                        <Link 
                            href={route('bookings.create')}
                            className="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors"
                        >
                            + New Booking
                        </Link>
                    </div>
                </div>

                {/* Stats Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div className="bg-white p-6 rounded-xl shadow-sm border">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600">Total Clients</p>
                                <p className="text-3xl font-bold text-gray-900">{stats.total_clients}</p>
                                <p className="text-sm text-green-600">{stats.active_clients} active</p>
                            </div>
                            <div className="text-4xl">👥</div>
                        </div>
                    </div>

                    <div className="bg-white p-6 rounded-xl shadow-sm border">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600">Travel Packages</p>
                                <p className="text-3xl font-bold text-gray-900">{stats.total_packages}</p>
                                <p className="text-sm text-blue-600">{stats.active_packages} active</p>
                            </div>
                            <div className="text-4xl">🏖️</div>
                        </div>
                    </div>

                    <div className="bg-white p-6 rounded-xl shadow-sm border">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600">Total Bookings</p>
                                <p className="text-3xl font-bold text-gray-900">{stats.total_bookings}</p>
                                <p className="text-sm text-yellow-600">{stats.pending_bookings} pending</p>
                            </div>
                            <div className="text-4xl">📋</div>
                        </div>
                    </div>

                    <div className="bg-white p-6 rounded-xl shadow-sm border">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-sm font-medium text-gray-600">Total Revenue</p>
                                <p className="text-3xl font-bold text-gray-900">{formatCurrency(stats.total_revenue)}</p>
                                <p className="text-sm text-red-600">{formatCurrency(stats.pending_payments)} pending</p>
                            </div>
                            <div className="text-4xl">💰</div>
                        </div>
                    </div>
                </div>

                {/* Content Grid */}
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {/* Recent Bookings */}
                    <div className="bg-white rounded-xl shadow-sm border">
                        <div className="p-6 border-b">
                            <div className="flex justify-between items-center">
                                <h2 className="text-xl font-semibold">📋 Recent Bookings</h2>
                                <Link 
                                    href={route('bookings.index')}
                                    className="text-indigo-600 hover:text-indigo-800 text-sm font-medium"
                                >
                                    View all
                                </Link>
                            </div>
                        </div>
                        <div className="p-6">
                            {recentBookings.length > 0 ? (
                                <div className="space-y-4">
                                    {recentBookings.map((booking) => (
                                        <div key={booking.id} className="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                            <div>
                                                <p className="font-medium">{booking.booking_reference}</p>
                                                <p className="text-sm text-gray-600">{booking.client.name}</p>
                                                <p className="text-sm text-gray-500">{booking.travel_package.destination}</p>
                                            </div>
                                            <div className="text-right">
                                                <p className="font-medium">{formatCurrency(booking.total_amount)}</p>
                                                <span className={`inline-block px-2 py-1 text-xs rounded-full ${getStatusColor(booking.booking_status)}`}>
                                                    {booking.booking_status}
                                                </span>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="text-gray-500 text-center py-8">No recent bookings</p>
                            )}
                        </div>
                    </div>

                    {/* Recent Clients */}
                    <div className="bg-white rounded-xl shadow-sm border">
                        <div className="p-6 border-b">
                            <div className="flex justify-between items-center">
                                <h2 className="text-xl font-semibold">👥 New Clients</h2>
                                <Link 
                                    href={route('clients.index')}
                                    className="text-indigo-600 hover:text-indigo-800 text-sm font-medium"
                                >
                                    View all
                                </Link>
                            </div>
                        </div>
                        <div className="p-6">
                            {recentClients.length > 0 ? (
                                <div className="space-y-4">
                                    {recentClients.map((client) => (
                                        <div key={client.id} className="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                            <div>
                                                <p className="font-medium">{client.name}</p>
                                                <p className="text-sm text-gray-600">{client.email}</p>
                                                <p className="text-sm text-gray-500">Joined {formatDate(client.created_at)}</p>
                                            </div>
                                            <span className={`inline-block px-2 py-1 text-xs rounded-full ${getStatusColor(client.status)}`}>
                                                {client.status}
                                            </span>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="text-gray-500 text-center py-8">No recent clients</p>
                            )}
                        </div>
                    </div>
                </div>

                {/* Upcoming Packages */}
                <div className="bg-white rounded-xl shadow-sm border">
                    <div className="p-6 border-b">
                        <div className="flex justify-between items-center">
                            <h2 className="text-xl font-semibold">🏖️ Upcoming Travel Packages</h2>
                            <Link 
                                href={route('travel-packages.index')}
                                className="text-indigo-600 hover:text-indigo-800 text-sm font-medium"
                            >
                                View all
                            </Link>
                        </div>
                    </div>
                    <div className="p-6">
                        {upcomingPackages.length > 0 ? (
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                {upcomingPackages.map((pkg) => (
                                    <div key={pkg.id} className="p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg border">
                                        <h3 className="font-semibold text-gray-900">{pkg.name}</h3>
                                        <p className="text-sm text-gray-600 mb-2">📍 {pkg.destination}</p>
                                        <p className="text-sm text-gray-500 mb-2">Starts: {formatDate(pkg.start_date)}</p>
                                        <div className="flex justify-between items-center">
                                            <span className="font-medium text-green-600">{formatCurrency(pkg.price)}</span>
                                            <span className="text-sm text-gray-500">{pkg.available_spots} spots left</span>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <p className="text-gray-500 text-center py-8">No upcoming packages</p>
                        )}
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}