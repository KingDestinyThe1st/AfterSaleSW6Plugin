import Plugin from 'src/plugin-system/plugin.class';

export default class DiscountTimerPlugin extends Plugin {
    // Default options in case Twig doesn't provide them
    static options = {
        dates: {},
        timers: {},
        timerDisplaySelector: '#after-sale-offer-timer',
        timerHeadingSelector: '#after-sale-offer-timer-heading'
    };

    init() {

        this._expiredEndTimes = [];
        this._endTimes = [];

        this._timerHeadingElement = this.el.querySelector(this.options.timerHeadingSelector);
        this._timerElement = this.el.querySelector(this.options.timerDisplaySelector);
        if (!this._timerElement) return;

        this._calculateTargetTime();
        this._startCountdown();
    }

    _calculateTargetTime() {

        // Loop through the data passed from Twig
        Object.keys(this.options.dates).forEach(id => {

            // UTC time used here
            const startDate = new Date(this.options.dates[id].date.replace(' ', 'T').split('.')[0] + 'Z');
            const durationInSeconds = parseInt(this.options.timers[id]) * 60;

            // End time = start date + duration
            const endTime = startDate.getTime() + (durationInSeconds * 1000);
            this._endTimes.push(endTime);
        });
         
        // Use the shortest timer (the one expiring soonest)
        this._targetTime = Math.min(...this._endTimes);
    }

    _startCountdown() {
        this._updateTimer(); // Initial call to avoid 1s delay
        
        this._interval = setInterval(() => {
            this._updateTimer();
        }, 1000);
    }

    _updateTimer() {
        const now = Date.parse(new Date().toISOString());
        const distance = this._targetTime - now;

        if(this._endTimes.length === 0){
            this._timerElement.innerHTML = `00:00:00`;
            clearInterval(this._interval);
            return;
        }

        if (distance <= 0) {
            this._timerElement.innerHTML = `00:00:00`;
            this._expiredEndTimes.push(this._targetTime);

            const newEndTimes = this._endTimes.filter(time => !this._expiredEndTimes.includes(time));
            if(newEndTimes.length === 0){
                clearInterval(this._interval);
                return;
            }

            this._targetTime = Math.min(...newEndTimes);
            return;
        }

        // Time calculations for hours, minutes and seconds
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Format with leading zeros
        const h = hours.toString().padStart(2, '0');
        const m = minutes.toString().padStart(2, '0');
        const s = seconds.toString().padStart(2, '0');

        this._timerElement.innerHTML = `${h}:${m}:${s}`;
    }

    destruct() {
        clearInterval(this._interval);
    }
}