import { Link, usePage } from '@inertiajs/react';
import {
    Bell,
    BookOpen,
    CalendarDays,
    CreditCard,
    GraduationCap,
    LayoutGrid,
    QrCode,
    Settings,
    Users,
    Wallet,
    Building2,
    Receipt,
} from 'lucide-react';
import type { ReactNode } from 'react';

type Workspace = {
    role: string;
    title: string | null;
    tenant: { name: string; city: string | null } | null;
} | null;

const instituteNav = [
    {
        href: '/overview',
        label: 'Overview',
        icon: LayoutGrid,
        group: 'Workspace',
    },
    { href: '/students', label: 'Students', icon: Users, group: 'Workspace' },
    { href: '/classes', label: 'Classes', icon: BookOpen, group: 'Workspace' },
    {
        href: '/attendance',
        label: 'Attendance',
        icon: QrCode,
        group: 'Workspace',
    },
    {
        href: '/schedule',
        label: 'Schedule',
        icon: CalendarDays,
        group: 'Workspace',
    },
    {
        href: '/payments',
        label: 'Payments',
        icon: CreditCard,
        group: 'Finance',
    },
    {
        href: '/payouts',
        label: 'Teacher payouts',
        icon: Wallet,
        group: 'Finance',
    },
    { href: '/reports', label: 'Reports', icon: Receipt, group: 'Finance' },
    { href: '/team', label: 'Team', icon: Users, group: 'Management' },
    {
        href: '/settings/institute',
        label: 'Settings',
        icon: Settings,
        group: 'Management',
    },
];

const teacherNav = [
    {
        href: '/teacher/schedule',
        label: 'My schedule',
        icon: CalendarDays,
        group: 'Teacher',
    },
    {
        href: '/teacher/classes',
        label: 'My classes',
        icon: BookOpen,
        group: 'Teacher',
    },
    {
        href: '/teacher/earnings',
        label: 'My earnings',
        icon: Wallet,
        group: 'Teacher',
    },
];

const platformNav = [
    {
        href: '/platform/institutes',
        label: 'Institutes',
        icon: Building2,
        group: 'Platform',
    },
    {
        href: '/platform/billing',
        label: 'Billing',
        icon: Receipt,
        group: 'Platform',
    },
];

export default function RosterlyLayout({ children }: { children: ReactNode }) {
    const page = usePage();
    const { auth, workspace, flash } = page.props as {
        auth: { user: { name: string } };
        workspace: Workspace;
        flash?: { success?: string | null };
    };
    const path = page.url.split('?')[0];
    const nav =
        workspace?.role === 'teacher'
            ? teacherNav
            : workspace?.role === 'platform'
              ? platformNav
              : instituteNav;
    const groups = [...new Set(nav.map((item) => item.group))];

    return (
        <div className="flex min-h-svh bg-[#f6f8fc] text-slate-900">
            <aside className="flex w-64 shrink-0 flex-col border-r border-slate-200 bg-white">
                <div className="flex items-center gap-2 px-5 py-5">
                    <div className="flex size-8 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold text-white">
                        R
                    </div>
                    <span className="text-lg font-semibold">Rosterly</span>
                </div>
                <div className="mx-4 mb-4 rounded-xl border border-slate-200 px-3 py-2">
                    <div className="text-sm font-medium">
                        {workspace?.tenant?.name ?? 'Platform admin'}
                    </div>
                    <div className="text-xs text-slate-500">
                        {workspace?.tenant?.city ?? 'All institutes'}
                    </div>
                </div>
                <nav className="flex-1 space-y-5 overflow-y-auto px-3 pb-4">
                    {groups.map((group) => (
                        <div key={group}>
                            <div className="mb-2 px-2 text-[11px] font-semibold tracking-wide text-slate-400 uppercase">
                                {group}
                            </div>
                            <div className="space-y-1">
                                {nav
                                    .filter((item) => item.group === group)
                                    .map((item) => {
                                        const active =
                                            path === item.href ||
                                            path.startsWith(`${item.href}/`);
                                        const Icon = item.icon;
                                        return (
                                            <Link
                                                key={item.href}
                                                href={item.href}
                                                className={`flex items-center gap-2 rounded-lg px-3 py-2 text-sm ${
                                                    active
                                                        ? 'bg-blue-50 font-medium text-blue-700'
                                                        : 'text-slate-600 hover:bg-slate-50'
                                                }`}
                                            >
                                                <Icon className="size-4" />
                                                {item.label}
                                            </Link>
                                        );
                                    })}
                            </div>
                        </div>
                    ))}
                </nav>
                <div className="border-t border-slate-200 px-4 py-4">
                    <div className="text-sm font-medium">{auth.user.name}</div>
                    <div className="text-xs text-slate-500">
                        {workspace?.title ?? workspace?.role}
                    </div>
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        className="mt-2 text-xs text-slate-500 hover:text-slate-800"
                    >
                        Log out
                    </Link>
                </div>
            </aside>
            <div className="flex min-w-0 flex-1 flex-col">
                <header className="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6">
                    <div className="text-sm text-slate-500">
                        {workspace?.role === 'platform'
                            ? 'Platform'
                            : workspace?.role === 'teacher'
                              ? 'Teacher'
                              : 'Workspace'}
                    </div>
                    <div className="flex items-center gap-3 text-slate-500">
                        <GraduationCap className="size-4" />
                        <Bell className="size-4" />
                    </div>
                </header>
                <main className="flex-1 p-6">
                    {flash?.success && (
                        <div className="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            {flash.success}
                        </div>
                    )}
                    {children}
                </main>
            </div>
        </div>
    );
}
