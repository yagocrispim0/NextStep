import MainLayout from '@/Layouts/MainLayout';
import { Head } from '@inertiajs/react';

export default function Dashboard() {
    return (
        <MainLayout>
            <Head title="Dashboard" />
            
            <div className="bg-white p-6 rounded-lg shadow-sm border border-slate-200">
                <h1 className="text-2xl font-bold text-slate-800">Welcome to NextStep</h1>
                <p className="mt-2 text-slate-600">
                    Bilola
                </p>
            </div>
        </MainLayout>
    );
}