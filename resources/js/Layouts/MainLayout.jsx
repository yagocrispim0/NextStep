import { Link, usePage, router } from '@inertiajs/react';

export default function MainLayout({ children }) {
    // Auth user data from backend
    const { auth } = usePage().props;
    const user = auth.user;
    const handleLogout = (e) => {
        e.preventDefault();
        router.post(route('logout'));
    }

    return (
        <div className="min-h-screen bg-slate-50 flex">
            {/* Sidebar Navigation */}
            <aside className="w-64 bg-white border-r border-slate-200 flex flex-col">
                <div className="p-6 text-2xl font-bold text-purple-800">NextStep</div>
                
                <nav className="flex-1 px-4 space-y-1">
                    <Link href="/dashboard" className="block p-3 rounded-md hover:bg-slate-100">Dashboard</Link>
                    
                    {/* Navigation based on user role (admin, coordinator, teacher) */}
                    {user.is_admin && (
                        <Link href="/users" className="block p-3 rounded-md hover:bg-slate-100">Staff Management</Link>
                    )}

                    {(user.is_admin || user.is_coordinator) && (
                        <Link href="/teachers" className="block p-3 rounded-md hover:bg-slate-100">Teacher Oversight</Link>
                    )}

                    <Link href="/students" className="block p-3 rounded-md hover:bg-slate-100">Students</Link>
                </nav>

                <div className="flex justify-between p-4 border-t border-slate-200 text-sm text-slate-500">
                    <span className="font-extrabold text-base text-bg text-slate-900">{user.name}</span>
                    <button onClick={handleLogout} className="ml-4 text-purple-700 hover:underline hover:font-bold">Logout</button>
                </div>
            </aside>

            {/* Main Content Area */}
            <main className="flex-1 p-10 overflow-y-auto">
                {children}
            </main>
        </div>
    );
}