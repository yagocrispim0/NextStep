import { useState } from 'react';
import MainLayout from '@/Layouts/MainLayout';
import { useForm, Head } from '@inertiajs/react';
import {
  Sheet,
  SheetContent,
  SheetDescription,
  SheetHeader,
  SheetTitle,
  SheetTrigger,
  SheetFooter,
} from "@/Components/ui/sheet";

export default function Index({ users, coordinators, roles }) {
    const [editingUser, setEditingUser] = useState(null);
    
    const { data, setData, put, processing, reset } = useForm({
        role: '',
        coordinator_id: '',
    });

    const openEditSheet = (user) => {
        setEditingUser(user);
        setData({
            role: user.role_value,
            coordinator_id: user.coordinators?.[0]?.id || '',
        });
    };

    const submit = (e) => {
        e.preventDefault();
        put(route('users.update', editingUser.id), {
            onSuccess: () => {
                setEditingUser(null);
                reset();
            },
        });
    };

    const userData = users.data || [];

    // Filter the users into coordinators and teachers
    const teachersList = userData.filter(user => user.role === 'teacher');
    const coordinatorsList = userData.filter(user=> user.role === 'coordinator');


    return (
        <MainLayout>
            <Head title="Staff Management" />
            <h1 className="text-2xl font-bold mb-6">Staff Management</h1>

            {/* Table 1: Coordinators */}
            <div className="mb-8">
                <h2 className="text-lg font-semibold mb-3 text-slate-700">Coordinators</h2>
                <div className="bg-white rounded-lg shadow border border-slate-200">
                    {coordinatorsList.map(user => (
                        <div key={user.id} className="p-4 border-b flex justify-between items-center last:border-0">
                            <div>
                                <p className="font-bold text-slate-900">{user.name}</p>
                                <span className="text-xs font-bold uppercase text-purple-600 bg-purple-50 px-2 py-1 rounded">Coordinator</span>
                            </div>
                            <button onClick={() => openEditSheet(user)} className="text-purple-700 font-medium hover:underline">
                                Edit
                            </button>
                        </div>
                    ))}
                </div>
            </div>

            {/* Table 2: Teachers */}
            <div>
                <h2 className="text-lg font-semibold mb-3 text-slate-700">Teachers</h2>
                <div className="bg-white rounded-lg shadow border border-slate-200">
                    {teachersList.map(user => (
                        <div key={user.id} className="p-4 border-b flex justify-between items-center last:border-0">
                            <div>
                                <p className="font-bold text-slate-900">{user.name}</p>
                                <p className="text-sm text-slate-500">
                                    Managed by: {user.coordinators?.[0]?.name || 'Unassigned'}
                                </p>
                            </div>
                            <button onClick={() => openEditSheet(user)} className="text-purple-700 font-medium hover:underline">
                                Edit
                            </button>
                        </div>
                    ))}
                </div>
            </div>

            {/* Shadcn Sheet Component */}
            <Sheet open={!!editingUser} onOpenChange={() => setEditingUser(null)}>
                <SheetContent>
                    <SheetHeader>
                        <SheetTitle>Edit {editingUser?.name}</SheetTitle>
                    </SheetHeader>

                    <form onSubmit={submit} className="space-y-6 mt-8">
                        <div>
                            <select
                                value={data.role}
                                onChange={e => setData('role', e.target.value)}
                                className="w-full mt-1 border-slate-300 rounded-md"
                            >
                                <option value="" disabled hidden>Select Role</option>
                                {roles.map(r => (
                                    <option key={r.value} value={r.value}>
                                        {r.name}
                                    </option>
                                ))}
                            </select>
                        </div>

                        {data.role === 'teacher' && (
                            <div>
                                <label className="text-sm font-medium">Current Coordinator</label>
                                <select
                                    value={data.coordinator_id}
                                    onChange={e => setData('coordinator_id', e.target.value)}
                                    className="w-full mt-1 border-slate-300 rounded-md"
                                >
                                    <option value="">Select Coordinator</option>
                                    {coordinators.map(c => <option key={c.id} value={c.id}>{c.name}</option>)}
                                </select>
                            </div>
                        )}

                        <button className="w-full bg-purple-800 text-white py-2 rounded-md">
                            {processing ? 'Saving...' : 'Save Changes'}
                        </button>
                    </form>
                </SheetContent>
            </Sheet>
        </MainLayout>
    );
}