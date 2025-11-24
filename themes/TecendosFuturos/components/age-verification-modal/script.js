app.component('age-verification-modal', {
    template: $TEMPLATES['age-verification-modal'],

    data () {
        return {
            modalOpen: false,
            verified: null,
        }
    },

    beforeMount () {
        const verified = localStorage.getItem('ageVerification');
        if (verified != null) {
            this.verified = JSON.parse(verified);
        }
        this.modalOpen = !this.verified;
    },

    methods: {
        confirm () {
            localStorage.setItem('ageVerification', 'true');
            this.modalOpen = false;
            this.verified = true;
        },

        deny () {
            this.verified = false;
        },
    },
});
