document.addEventListener('alpine:init', () => {
    Alpine.data('anggotaListSearch', (totalCount = 0) => ({
        query: '',
        totalCount,

        get normalizedQuery() {
            return this.query.trim().toLowerCase();
        },

        get visibleCount() {
            if (!this.normalizedQuery) {
                return this.totalCount;
            }

            const items = this.$refs.listContainer?.querySelectorAll('[data-search-item]') ?? [];
            const visibleKeys = new Set();

            Array.from(items).forEach((el) => {
                if (!this.itemMatches(el)) {
                    return;
                }

                const key = el.dataset.searchKey
                    || `${el.dataset.searchNama}|${el.dataset.searchNo}`;

                visibleKeys.add(key);
            });

            return visibleKeys.size;
        },

        get noResults() {
            return this.normalizedQuery.length > 0 && this.visibleCount === 0;
        },

        itemMatches(el) {
            const keyword = this.normalizedQuery;

            if (!keyword) {
                return true;
            }

            const nama = (el.dataset.searchNama || '').toLowerCase();
            const noAnggota = (el.dataset.searchNo || '').toLowerCase();

            return nama.includes(keyword) || noAnggota.includes(keyword);
        },

        isItemVisible(el) {
            return this.itemMatches(el);
        },

        clearSearch() {
            this.query = '';
        },
    }));
});