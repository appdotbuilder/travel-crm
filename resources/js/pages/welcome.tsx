import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;

    return (
        <>
            <Head title="Travel CRM - Manage Your Travel Operations">
                <link rel="preconnect" href="https://fonts.bunny.net" />
                <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
            </Head>
            <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
                {/* Header */}
                <header className="bg-white shadow-sm">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between items-center py-6">
                            <div className="flex items-center">
                                <div className="text-2xl font-bold text-indigo-600">✈️ TravelCRM</div>
                            </div>
                            <div className="flex items-center space-x-4">
                                {auth.user ? (
                                    <Link
                                        href={route('dashboard')}
                                        className="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors"
                                    >
                                        Go to Dashboard
                                    </Link>
                                ) : (
                                    <>
                                        <Link
                                            href={route('login')}
                                            className="text-gray-600 hover:text-gray-900 px-3 py-2"
                                        >
                                            Log in
                                        </Link>
                                        <Link
                                            href={route('register')}
                                            className="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors"
                                        >
                                            Get Started
                                        </Link>
                                    </>
                                )}
                            </div>
                        </div>
                    </div>
                </header>

                {/* Hero Section */}
                <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                    <div className="text-center mb-16">
                        <h1 className="text-4xl md:text-6xl font-bold text-gray-900 mb-6">
                            🌍 Complete Travel CRM
                        </h1>
                        <p className="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                            Streamline your travel operations with our comprehensive CRM system. Manage clients, create travel packages, handle bookings, and generate insightful reports - all in one place.
                        </p>
                        <div className="flex flex-col sm:flex-row gap-4 justify-center">
                            {auth.user ? (
                                <Link 
                                    href={route('dashboard')}
                                    className="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition-colors text-lg font-semibold"
                                >
                                    Access Dashboard 🚀
                                </Link>
                            ) : (
                                <>
                                    <Link 
                                        href={route('register')}
                                        className="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition-colors text-lg font-semibold"
                                    >
                                        Start Free Trial 🚀
                                    </Link>
                                    <Link 
                                        href={route('login')}
                                        className="border-2 border-indigo-600 text-indigo-600 px-8 py-3 rounded-lg hover:bg-indigo-50 transition-colors text-lg font-semibold"
                                    >
                                        Sign In
                                    </Link>
                                </>
                            )}
                        </div>
                    </div>

                    {/* Features Grid */}
                    <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
                        <div className="bg-white p-6 rounded-xl shadow-md text-center">
                            <div className="text-4xl mb-4">👥</div>
                            <h3 className="text-xl font-semibold mb-3">Client Management</h3>
                            <p className="text-gray-600">
                                Store and manage detailed client profiles, preferences, and travel history. Keep track of contact information and special requirements.
                            </p>
                        </div>

                        <div className="bg-white p-6 rounded-xl shadow-md text-center">
                            <div className="text-4xl mb-4">🏖️</div>
                            <h3 className="text-xl font-semibold mb-3">Travel Packages</h3>
                            <p className="text-gray-600">
                                Create and manage comprehensive travel packages with destinations, pricing, inclusions, and availability tracking.
                            </p>
                        </div>

                        <div className="bg-white p-6 rounded-xl shadow-md text-center">
                            <div className="text-4xl mb-4">📋</div>
                            <h3 className="text-xl font-semibold mb-3">Booking System</h3>
                            <p className="text-gray-600">
                                Handle bookings efficiently with automated reference generation, payment tracking, and status management.
                            </p>
                        </div>

                        <div className="bg-white p-6 rounded-xl shadow-md text-center">
                            <div className="text-4xl mb-4">📊</div>
                            <h3 className="text-xl font-semibold mb-3">Reports & Analytics</h3>
                            <p className="text-gray-600">
                                Generate detailed reports on clients, bookings, revenue, and package performance to make informed decisions.
                            </p>
                        </div>
                    </div>

                    {/* Dashboard Preview */}
                    <div className="bg-white rounded-xl shadow-xl p-8 mb-16">
                        <h2 className="text-3xl font-bold text-center mb-8">📈 Powerful Dashboard</h2>
                        <div className="grid md:grid-cols-3 gap-6">
                            <div className="bg-blue-50 p-6 rounded-lg">
                                <h3 className="font-semibold text-blue-900 mb-2">Real-time Statistics</h3>
                                <p className="text-blue-700">Track clients, bookings, revenue, and package performance at a glance</p>
                            </div>
                            <div className="bg-green-50 p-6 rounded-lg">
                                <h3 className="font-semibold text-green-900 mb-2">Recent Activity</h3>
                                <p className="text-green-700">Stay updated with latest bookings, new clients, and upcoming packages</p>
                            </div>
                            <div className="bg-purple-50 p-6 rounded-lg">
                                <h3 className="font-semibold text-purple-900 mb-2">Quick Actions</h3>
                                <p className="text-purple-700">Create new bookings, add clients, and manage packages efficiently</p>
                            </div>
                        </div>
                    </div>

                    {/* CTA Section */}
                    <div className="bg-indigo-600 rounded-xl text-white p-8 text-center">
                        <h2 className="text-3xl font-bold mb-4">Ready to Transform Your Travel Business? 🎯</h2>
                        <p className="text-xl mb-6 opacity-90">
                            Join thousands of travel professionals who trust our CRM to manage their operations
                        </p>
                        {auth.user ? (
                            <Link 
                                href={route('dashboard')}
                                className="bg-white text-indigo-600 px-8 py-3 rounded-lg hover:bg-gray-100 transition-colors text-lg font-semibold inline-block"
                            >
                                Access Your Dashboard ✈️
                            </Link>
                        ) : (
                            <Link 
                                href={route('register')}
                                className="bg-white text-indigo-600 px-8 py-3 rounded-lg hover:bg-gray-100 transition-colors text-lg font-semibold inline-block"
                            >
                                Get Started Today ✈️
                            </Link>
                        )}
                    </div>
                </main>

                {/* Footer */}
                <footer className="bg-white border-t mt-16">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                        <div className="text-center text-gray-600">
                            <p>&copy; 2024 TravelCRM. Built for travel professionals.</p>
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}