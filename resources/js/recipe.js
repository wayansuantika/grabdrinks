import { track } from './site';

// Servings stepper, ml/oz toggle, share and the sticky mobile buy bar.
export default (baseServings = 1, title = '') => ({
    base: baseServings,
    servings: baseServings,
    unit: 'ml',
    showBar: false,
    shared: false,

    init() {
        this.$watch('servings', (v) => track('recipe_engage', { recipe: this.$root.dataset.recipe, action: 'servings', value: v }));
        this.$watch('unit', (v) => track('recipe_engage', { recipe: this.$root.dataset.recipe, action: 'unit', value: v }));
        let ticking = false;
        const list = this.$refs.list;
        const check = () => {
            this.showBar = !!list && list.getBoundingClientRect().bottom < 0;
            ticking = false;
        };
        addEventListener('scroll', () => {
            if (!ticking) { ticking = true; requestAnimationFrame(check); }
        }, { passive: true });
        check();
    },

    fmt(n) {
        return (Math.round(n * 100) / 100).toString();
    },

    amt(amount, unit) {
        const v = amount * (this.servings / this.base);
        if (unit === 'ml') {
            if (this.unit === 'ml') return `${Math.round(v * 10) / 10} ml`;
            const q = Math.round((v / 29.57) * 4) / 4;
            const whole = Math.floor(q);
            const frac = { 0.25: '1/4', 0.5: '1/2', 0.75: '3/4' }[q - whole] || '';
            return `${whole ? whole : ''}${whole && frac ? ' ' : ''}${frac || (whole ? '' : '0')} oz`;
        }
        const label = unit ? ' ' + (v === 1 ? unit : this.plural(unit)) : '';
        return `${this.fmt(v)}${label}`;
    },

    plural(u) {
        return { dash: 'dashes', leaf: 'leaves', pinch: 'pinches', piece: '', barspoon: 'barspoons' }[u] ?? u + 's';
    },

    print() {
        track('recipe_engage', { recipe: this.$root.dataset.recipe, action: 'print' });
        window.print();
    },

    async share() {
        track('recipe_engage', { recipe: this.$root.dataset.recipe, action: 'share' });
        try {
            if (navigator.share) {
                await navigator.share({ title, url: location.href });
            } else {
                await navigator.clipboard.writeText(location.href);
                this.shared = true;
                setTimeout(() => (this.shared = false), 2000);
            }
        } catch (e) { /* cancelled */ }
    },
});
