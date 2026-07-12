import { Head, router, Link, usePage } from '@inertiajs/react';
import AppLayout from '../../../Layouts/AppLayout';
import StatCard from '../../../Components/StatCard';
import StatusBadge from '../../../Components/StatusBadge';
import { Users, Shield, UserCheck, UserPlus, Search, Edit2, Trash2 } from 'lucide-react';
import { useState } from 'react';

export default function Index({ users, totalUser, adminCount, pegawaiCount, search: initialSearch }) {
    const [search, setSearch] = useState(initialSearch || '');
    const { auth } = usePage().props;
    const currentUserId = auth.user?.id;

    const handleSearch = (e) => {
        e.preventDefault();
        router.get(route('admin.users'), { search }, { preserveState: true });
    };

    const handleDelete = (user) => {
        if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
            router.delete(route('admin.users.destroy', user.id));
        }
    };

    return (
        <AppLayout
            title="User Management Center"
            subtitle="Manajemen Akun Pengguna Sistem Laundry"
        >
            <Head title="User Management" />

            <div className="space-y-8 animate-fade-in">
                {/* Top Search and Action */}
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <form onSubmit={handleSearch} className="w-full sm:w-80 order-2 sm:order-1">
                        <div className="relative">
                            <span className="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <Search className="w-4 h-4" />
                            </span>
                            <input
                                type="text"
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Cari user..."
                                className="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-1 focus:ring-teal-500 focus:border-teal-500 shadow-sm"
                            />
                        </div>
                    </form>

                    <Link
                        href={route('admin.users.create')}
                        className="flex items-center gap-2 px-5 py-3 bg-teal-600 hover:bg-teal-700 active:scale-[0.98] text-white text-sm font-semibold rounded-xl shadow-sm transition-all order-1 sm:order-2 ml-auto"
                    >
                        <UserPlus className="w-4 h-4" />
                        <span>Tambah User</span>
                    </Link>
                </div>

                {/* Stats Cards Row */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <StatCard label="Total User" value={totalUser} icon={Users} color="blue" />
                    <StatCard label="Admin" value={adminCount} icon={Shield} color="rose" />
                    <StatCard label="Pegawai" value={pegawaiCount} icon={UserCheck} color="emerald" />
                </div>

                {/* Table Section */}
                <div className="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr className="bg-slate-50/50 border-b border-slate-100 text-slate-400 font-semibold">
                                    <th className="py-4 px-6 w-16">No</th>
                                    <th className="py-4 px-6">Nama</th>
                                    <th className="py-4 px-6">Username</th>
                                    <th className="py-4 px-6">Role</th>
                                    <th className="py-4 px-6">Status</th>
                                    <th className="py-4 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-50">
                                {users.length > 0 ? (
                                    users.map((u, index) => (
                                        <tr key={u.id} className="hover:bg-slate-50/30 transition-colors">
                                            <td className="py-4 px-6 text-slate-400 font-semibold">{index + 1}</td>
                                            <td className="py-4 px-6 font-semibold text-slate-700">{u.name}</td>
                                            <td className="py-4 px-6 text-slate-500 font-medium">{u.username}</td>
                                            <td className="py-4 px-6">
                                                <StatusBadge status={u.role} type="machine" />
                                            </td>
                                            <td className="py-4 px-6">
                                                <StatusBadge status={u.status} />
                                            </td>
                                            <td className="py-4 px-6 flex items-center justify-center gap-2">
                                                {/* Edit Button */}
                                                <Link
                                                    href={route('admin.users.edit', u.id)}
                                                    className="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition-colors"
                                                >
                                                    <Edit2 className="w-3.5 h-3.5" />
                                                </Link>

                                                {/* Delete Button - disabled for current user */}
                                                {currentUserId !== u.id ? (
                                                    <button
                                                        onClick={() => handleDelete(u)}
                                                        className="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-100 transition-colors"
                                                    >
                                                        <Trash2 className="w-3.5 h-3.5" />
                                                    </button>
                                                ) : (
                                                    <span className="w-8 h-8 rounded-lg bg-slate-50 text-slate-300 flex items-center justify-center cursor-not-allowed">
                                                        <Trash2 className="w-3.5 h-3.5" />
                                                    </span>
                                                )}
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="6" className="py-10 text-center text-slate-400">
                                            <Users className="w-8 h-8 mx-auto mb-3 text-slate-300" />
                                            Tidak ada data pengguna
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
