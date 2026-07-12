import { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { ChevronDown, UserCircle, LogOut } from 'lucide-react';
import { router } from '@inertiajs/react';

export default function TopNavbar({ title = 'Dashboard', subtitle = 'Monitoring & Management' }) {
    const { auth } = usePage().props;
    const user = auth.user;
    const [dropdownOpen, setDropdownOpen] = useState(false);

    const handleLogout = (e) => {
        e.preventDefault();
        router.post(route('logout'));
    };

    return (
        <div className="hidden lg:flex items-center justify-between bg-white border-b border-slate-100 px-10 py-5 sticky top-0 z-30 shadow-sm/50">
            {/* Page Title */}
            <div>
                <h2 className="text-xl font-bold text-slate-800">{title}</h2>
                <p className="text-xs text-slate-400 mt-0.5">{subtitle}</p>
            </div>

            {/* Header Actions */}
            <div className="flex items-center gap-6">
                {/* User Profile Dropdown */}
                <div className="relative">
                    <button
                        onClick={() => setDropdownOpen(!dropdownOpen)}
                        className="flex items-center gap-3 hover:opacity-85 transition-opacity focus:outline-none"
                    >
                        <div className="w-10 h-10 rounded-full bg-teal-600 text-white flex items-center justify-center font-bold shadow-inner uppercase">
                            {user?.name?.substring(0, 2) || 'US'}
                        </div>
                        <div className="text-left">
                            <p className="text-sm font-semibold text-slate-700 leading-none">
                                {user?.name || 'User'}
                            </p>
                            <span className="text-[10px] text-slate-400 font-medium capitalize mt-1 inline-block">
                                {user?.role || 'user'} - Shift Pagi
                            </span>
                        </div>
                        <ChevronDown
                            className={`w-3 h-3 text-slate-400 transition-transform ${
                                dropdownOpen ? 'rotate-180' : ''
                            }`}
                        />
                    </button>

                    {/* Dropdown Menu */}
                    {dropdownOpen && (
                        <>
                            <div
                                className="fixed inset-0 z-40"
                                onClick={() => setDropdownOpen(false)}
                            />
                            <div className="absolute right-0 mt-3 w-56 bg-white rounded-2xl border border-slate-100 shadow-xl py-2 z-50 overflow-hidden">
                                <div className="px-4 py-3 border-b border-slate-50 bg-slate-50/30">
                                    <p className="text-xs text-slate-400 font-medium">Masuk Sebagai</p>
                                    <p className="text-sm font-bold text-slate-800 mt-0.5 capitalize">
                                        {user?.role || 'user'}
                                    </p>
                                </div>
                                <Link
                                    href={route('profile.edit')}
                                    className="flex items-center gap-3 px-4 py-3 text-sm text-slate-600 hover:bg-slate-50 hover:text-teal-600 transition-colors"
                                >
                                    <UserCircle className="w-4 h-4 text-slate-400" />
                                    <span>Profil Saya</span>
                                </Link>
                                <div className="h-px bg-slate-50 my-1"></div>
                                <button
                                    onClick={handleLogout}
                                    className="w-full text-left flex items-center gap-3 px-4 py-3 text-sm text-rose-600 hover:bg-rose-50 transition-colors"
                                >
                                    <LogOut className="w-4 h-4 text-rose-400" />
                                    <span>Logout</span>
                                </button>
                            </div>
                        </>
                    )}
                </div>
            </div>
        </div>
    );
}
