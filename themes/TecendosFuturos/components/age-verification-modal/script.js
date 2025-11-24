app.component('age-verification-modal', {
    template: $TEMPLATES['age-verification-modal'],

    data () {
        return {
            modalOpen: false,
            verified: null,
        }
    },

    beforeMount () {
        const verified = sessionStorage.getItem('ageVerification');
        if (verified != null) {
            this.verified = JSON.parse(verified);
        }
        this.modalOpen = !this.verified;
    },

    methods: {
        confirm () {
            sessionStorage.setItem('ageVerification', 'true');
            this.modalOpen = false;
            this.verified = true;
        },

        deny () {
            this.verified = false;
        },
    },
});
