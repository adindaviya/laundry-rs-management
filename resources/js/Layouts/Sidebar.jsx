import { Link, usePage } from '@inertiajs/react';
import {
    X,
    PieChart,
    Shirt,
    RefreshCw,
    Package,
    Truck,
    TrendingUp,
    Settings,
    Users,
    LogOut
} from 'lucide-react';
import { router } from '@inertiajs/react';

export default function Sidebar({ isOpen, onClose }) {
    const { auth, component = '' } = usePage().props;
    const user = auth.user;

    const isActive = (routeName) => {
        return component?.startsWith(routeName) ?? false;
    };

    const adminNavItems = [
        { route: 'admin.dashboard', component: 'Admin/Dashboard', icon: PieChart, label: 'Dashboard' },
        { route: 'admin.linens', component: 'Admin/Linens', icon: Shirt, label: 'Manajemen Linen' },
        { route: 'admin.laundry', component: 'Admin/Laundry', icon: RefreshCw, label: 'Monitoring Laundry' },
        { route: 'admin.stok', component: 'Admin/Stok', icon: Package, label: 'Monitoring Stok' },
        { route: 'admin.distribusi', component: 'Admin/Distribusi', icon: Truck, label: 'Distribusi Linen' },
        { route: 'admin.laporan', component: 'Admin/Laporan', icon: TrendingUp, label: 'Laporan' },
        { route: 'admin.mesin', component: 'Admin/Mesin', icon: Settings, label: 'Master Mesin' },
        { route: 'admin.users', component: 'Admin/Users', icon: Users, label: 'Kelola User' },
    ];

    const pegawaiNavItems = [
        { route: 'pegawai.dashboard', component: 'Pegawai/Dashboard', icon: PieChart, label: 'Dashboard' },
        { route: 'pegawai.linens', component: 'Pegawai/Linens', icon: Shirt, label: 'Pengelolaan Linen' },
        { route: 'pegawai.laundry', component: 'Pegawai/Laundry', icon: RefreshCw, label: 'Proses Laundry' },
        { route: 'pegawai.stok', component: 'Pegawai/Stok', icon: Package, label: 'Kelola Stok Linen' },
        { route: 'pegawai.distribusi', component: 'Pegawai/Distribusi', icon: Truck, label: 'Distribusi Linen' },
    ];

    const navItems = user?.role === 'admin' ? adminNavItems : pegawaiNavItems;

    const handleLogout = (e) => {
        e.preventDefault();
        router.post(route('logout'));
    };

    return (
        <aside
            className={`fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-100 flex flex-col justify-between transition-transform transform ${
                isOpen ? 'translate-x-0' : '-translate-x-full'
            } lg:translate-x-0 lg:static lg:h-screen lg:flex shadow-sm`}
        >
            <div className="flex flex-col flex-1">
                {/* Sidebar Header */}
                <div className="p-6 border-b border-slate-50 flex items-center justify-between">
                    <div className="flex items-center gap-3">
                        <img src="/logo.png" alt="Inocare Logo" className="h-10 w-auto" />
                        <div>
                            <h2 className="text-base font-bold text-teal-800 tracking-wide leading-none">INOCARE</h2>
                            <p className="text-[10px] font-semibold text-slate-500 mt-1">Laundry Management</p>
                            <p className="text-[8px] text-slate-400">Hospital Information System</p>
                        </div>
                    </div>
                    <button
                        onClick={onClose}
                        className="lg:hidden text-slate-400 hover:text-slate-600"
                    >
                        <X className="w-5 h-5" />
                    </button>
                </div>

                {/* Navigation Items */}
                <nav className="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                    {navItems.map(({ route: routeName, component: componentName, icon: Icon, label }) => {
                        const active = isActive(componentName);

                        return (
                            <Link
                                key={routeName}
                                href={route(routeName)}
                                className={`flex items-center gap-4 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 ${
                                    active
                                        ? 'bg-teal-50 text-teal-700 font-semibold shadow-sm'
                                        : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800'
                                }`}
                            >
                                <Icon className="w-[18px] h-[18px]" />
                                <span>{label}</span>
                            </Link>
                        );
                    })}
                </nav>
            </div>

            {/* Sidebar Footer / Logout */}
            <div className="p-6 border-t border-slate-50 bg-slate-50/20">
                <button
                    onClick={handleLogout}
                    className="w-full flex items-center justify-center gap-3 px-4 py-3 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-sm font-medium transition-all duration-150"
                >
                    <LogOut className="w-[18px] h-[18px]" />
                    <span>Keluar Sistem</span>
                </button>
            </div>
        </aside>
    );
}
