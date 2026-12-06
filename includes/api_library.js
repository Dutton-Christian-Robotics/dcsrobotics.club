import { sortObjectArray } from "/includes/library.js";

export class FtcEvent {
	seasonCode;
	eventCode;
	eventName;
	eventVenueName;
	eventAddress;
	eventCity;
	eventState;
	eventWebsite;
	regionCode;
	hasStarted;
	hasEnded;
	type;
	startDate;
	endDate;
	matches = new Map();
	teams = new Map();
	awards = [];
	statsByTeam = new Map();
	awardsByTeam = new Map();
	rankings = new Map();

	contructor() {

	}

	static fromJson(json) {
		let event = new FtcEvent();
		Object.entries(json).forEach(([k, v]) => event[k] = v);
		return event;
	}
	


	matchesForTeam(teamNumber) {
		return Array.from(this.matches.values()).filter((m) => m.hasTeam(teamNumber));
	}
	
	rankForTeam(teamNumber) {
		if (this.rankings.has(teamNumber)) {
			return this.rankings.get(teamNumber).rank;	
		} else {
			return this.team(teamNumber).eventRank();
		}
	}
	
	team(teamNumber) {
		return this.teams.get(`${teamNumber}`);
	}
	
	matchCount() {
		return this.matches.size;
	}
	
	teamsByRank() {
		// console.debug(sortObjectArray(
		// 		Array.from(this.teams.values()).filter((t) => !!t.eventRank()),
		// 		(x) => x.eventRank()
		// 	));
		return sortObjectArray(
			Array.from(this.teams.values()).filter((t) => {
				return !!t.eventRank() || this.rankings.has(t.teamNumber);
			}),
			(x) => {
				// return this.rankings.get(x.teamNumber).rank;
				return x.eventRank();
			}
		);
	}
	
	hasNextMatch() {
		return Array.from(this.matches.values()).filter((m) => !m.hasBeenPlayed).length > 0;
	}
	nextMatch() {
		return Array.from(this.matches.values()).find((m) => !m.hasBeenPlayed);
	}
	currentMatch() {
		const n = this.nextMatch().id;
		if (n > 1) {
			return Array.from(this.matches.values()).find((m) => m.id == (n - 1));
			// return Array.from(this.matches.values())[n - 1];
		} else {
			return null;
		}
	}
	
}

export class FtcAwardGiven {
	season;
	eventCode;
	teamNumber;
	type;
	placement;
	divisionName;
	personName;
	
	constructor() {
		
	}
	
}

export class FtcMatch {
	id;
	ftcEvent;
	scheduledStartTime;	
	actualStartTime;
	scores;	
	series;	
	actualStartTime;	
	hasBeenPlayed;
	
	constructor() {

	}

	hasTeam(teamNumber) {
		return this.teams.some((t) => t.teamNumber == teamNumber);
	}

	team(teamNumber) {
		return this.teams.filter((t) => t.teamNumber == teamNumber);
	}

	withoutTeam(teamNumber) {
		return this.teams.filter((t) => t.teamNumber !== teamNumber);
	}

	opponents(teamNumber) {
		const x = this.team(teamNumber)[0];
		return this.teams.filter((t) => t.alliance !== x.alliance);
	}

	partners(teamNumber) {
		const x = this.team(teamNumber)[0];
		return this.teams.filter((t) => (t.alliance == x.alliance) && (t.teamNumber !== teamNumber));
	}
	
	isQualification() {
		return this.tournamentLevel == "Quals";
	}

	isTournament() {
		return this.tournamentLevel !== "Quals";
	}

	matchName() {
		return `${this.tournamentLevel.replace("Quals", "Qualification Match").replace("DoubleElim", "Tournament Match")} ${this.isTournament() ? this.series : this.id}`;
	}
	
	redTeams() {
		return this.teams.filter((t) => t.alliance == 'Red');
	}

	blueTeams() {
		return this.teams.filter((t) => t.alliance == 'Blue');
	}
	
	totalPointsRed() {
		if (this.hasBeenPlayed) {
			return this.scores.red.totalPoints;
		} else {
			return undefined;
		}
	}
	
	totalPointsBlue() {
		if (this.hasBeenPlayed) {
			return this.scores.blue.totalPoints;
		} else {
			return undefined;
		}
		
	}

	winningAlliance() {
		if (!this.scores) {
			return "";
		} else if (this.scores.red.totalPoints > this.scores.blue.totalPoints) {
			return "red";
		} else {
			return "blue";
		}
	}
	
	scheduledStartTimeAsLuxon() {
		return luxon.DateTime.fromISO(this.scheduledStartTime);
	}

}

export class FtcTeam {
	teamNumber;
	city;
	schoolName;
	state;
	stats;
	awards;
	
	eventRank() {
		if (Object.hasOwn(this, 'stats') && !!this.stats) {
			return this.stats.rank;
		} else {
			return null;
		}
	}
	
	
}

export class FtcMatchTeamInfo {
	match;
	alliance;
	station;
	teamNumber;
	allianceRole;
	isSurrogate;
	wasNoShow;
	wasOnField;
	
	isTeam(teamNumber) {
		return `${this.teamNumber}` == `${teamNumber}`;
	}
	
	isRed() {
		return /^r/i.test(this.alliance);
	}

	isBlue() {
		return /^b/i.test(this.alliance);
	}
	
	isWinningAlliance() {
		return this.alliance.toLowerCase() == this.match.winningAlliance().toLowerCase();
	}
}

export class FtcTeamEventStats {
	teamNumber
	team;
	rank;
	wins
	losses;
	ties;
}

class DataApi {

	baseUrl = "";
	seasonCode = "";
	
	eventFieldMapper = {};

	constructor() {}

	getEventMatches() {}

	getEvent() {}
	
	loadEvent() {}

}

export class LocalFtcEventApi extends DataApi {
	baseUrl = "/api/ftc/";

	constructor(opts = {}) {
		super();
		if (Object.hasOwn(opts, "seasonCode")) {
			this.seasonCode = opts.seasonCode;
		}
	}
	
	getEventAdvancementData(eventCode, season = null) {
		season ??= this.seasonCode;
		
		return fetch(`${this.baseUrl}?what=advancement&season=${season}&eventCode=${eventCode}`);
	}
	
	getLeagueRankings(regionCode, leagueCode, season = null) {
		season ??= this.seasonCode;
		return fetch(`${this.baseUrl}?what=league-rankings&season=${season}&regionCode=${regionCode}&leagueCode=${leagueCode}`);		
	}
	
	getEventRankings(eventCode, season = null) {
		season ??= this.seasonCode;
		return fetch(`${this.baseUrl}?what=event-rankings&season=${season}&eventCode=${eventCode}`);		
	}

}

export class FtcScoutApi extends DataApi {
	baseUrl = "https://api.ftcscout.org/rest/v1/";
	seasonCode = "";
	
	
	static eventFieldMapper = {
		"seasonCode": "season",
		"regionCode": "regionCode",
		"eventCode": "code",
		"eventName": "name",
		"eventVenue": "venue",
		"eventAddress": "address",
		"eventCity": "city",
		"eventState": "state",
		"type": "type",
		"eventWebsite": "website",
		"startDate": "start",
		"endDate": "end",
		"hasStarted": "started",
		"hasEnded": "finished",
	};
	
	static matchFieldMapper = {
		"id": "id",
		"hasBeenPlayed": "hasBeenPlayed",
		"scheduledStartTime": "scheduledStartTime",
		"actualStartTime": "actualStartTime",
		"tournamentLevel": "tournamentLevel",
		"series": "series",
		"teams": "teams",
		"scores": "scores"
	}
	
	static matchTeamInfoMapper = {
		"alliance": "alliance",
		"station": "station",
		"teamNumber": "teamNumber",
		"allianceRole": "allianceRole",
		"isSurrogate": "surrogate",
		"wasNoShow": "noShow",
		"wasOnField": "onField",
	}
	
	static teamEventStatsMapper = {
		"rank": "rank",
		"rankingPoints": "rp",
		"teamNumber": "teamNumber",
		"wins": "wins",
		"losses": "losses",
		"ties": "ties"	
	};
	
	static eventTeamMapper = {
		"teamNumber": "teamNumber",
		"stats": "stats"
	}

	static eventAwardMapper = {
		"eventCode": "eventCode",
		"season": "season",
		"teamNumber": "teamNumber",
		"type": "type",
		"placement": "placement",
		"divisionName": "divisionName",
		"personName": "personName",
	}

	constructor(opts = {}) {
		super();
		if (Object.hasOwn(opts, "seasonCode")) {
			this.seasonCode = opts.seasonCode;
		}
	}

	getEventMatchesData(eventCode, season = null) {
		season ??= this.seasonCode;
		return fetch(`${this.baseUrl}events/${season}/${eventCode}/matches`);
	}

	getEventAwardsData(eventCode, season = null) {
		season ??= this.seasonCode;
		return fetch(`${this.baseUrl}events/${season}/${eventCode}/awards`);
	}

	getEventData(eventCode, season = null) {
		season ??= this.seasonCode;
		return fetch(`${this.baseUrl}events/${season}/${eventCode}`);
	}

	getEventTeamsData(eventCode, season = null) {
		season ??= this.seasonCode;
		return fetch(`${this.baseUrl}events/${season}/${eventCode}/teams`);

	}

	getTeamData(teamCode) {
		return fetch(`${this.baseUrl}teams/${teamCode}`);
	}

	getTeamEvents(teamCode, seasonCode) {
		seasonCode ??= this.seasonCode;
		return fetch(`${this.baseUrl}teams/${teamCode}/events/${seasonCode}`);
	}


	async createEvent(eventCode, season = null) {
		season ??= this.seasonCode;
		const json = await this.getEventData(eventCode, season).then((result) => result.json());

		const e = new FtcEvent();
		
		Object.entries(FtcScoutApi.eventFieldMapper).forEach(([a, b]) => {
			e[a] = json[b];
		});

		return e;
	}

	async addMatchesToEvent(event) {
		const matchData = await this.getEventMatchesData(event.eventCode, event.seasonCode).then((results) => results.json());
		matchData.forEach((x) => {
			const m = new FtcMatch();
			Object.entries(FtcScoutApi.matchFieldMapper).forEach(([a, b]) => {
				if (a == "teams") {
					m.teams = x[b].map((y) => {
						const s = new FtcMatchTeamInfo();
						s.match = m;
						Object.entries(FtcScoutApi.matchTeamInfoMapper).forEach(([c, d]) => {
							s[c] = y[d];
						});
						return s;
					});
				} else {
					m[a] = x[b];
					
				}
			});
			// console.debug(m);
			event.matches.set(m.id, m);
		});
	}

	async addTeamsToEvent(event) {
		const teamData = await this.getEventTeamsData(event.eventCode, event.seasonCode).then((results) => results.json());
		teamData.forEach((x) => {
			const t = new FtcTeam();
			Object.entries(FtcScoutApi.eventTeamMapper).forEach(([a, b]) => {
				if ((a == "stats") && !!x[b]) {
					const s = new FtcTeamEventStats();
					Object.entries(FtcScoutApi.teamEventStatsMapper).forEach(([c, d]) => {
						s[c] = x[b][d];
					});
					t.stats = s;
				} else {
					t[a] = x[b];
				}
			});
			
			// Object.assign(t, x);
			// console.debug(t);
			event.teams.set(`${t.teamNumber}`, t);
		});
	}

	async addAwardsToEvent(event) {
		const awardData = await this.getEventAwardsData(event.eventCode, event.seasonCode).then((results) => results.json());
		awardData.forEach((x) => {
			const award = new FtcAwardGiven();
			Object.entries(FtcScoutApi.eventAwardMapper).forEach(([a, b]) => {
				award[a] = x[b];
			});
			
			event.awards.push(award);
		});
		Object.entries(
			Object.groupBy(event.awards, (a) => a.teamNumber)
		).map(([teamNumber, awards]) => {
			event.teams.get(teamNumber).awards = awards;
		})
	}	
	
	async getRankingsFromFtcApi(event, season = null) {
		season ??= this.seasonCode;
		const api = new LocalFtcEventApi({season: season ?? this.seasonCode });

		const rankingData = await api.getEventRankings(event.eventCode, season).then((results) => results.json());
		rankingData.rankings.forEach((x) => {
			event.rankings.set(x.teamNumber, x);
		});
		Array.from(event.teams.values()).forEach((t) => {
			t.stats.rank = event.rankings.get(t.teamNumber).rank;
		})
	}
	
	async loadEvent(eventCode, season = null) {
		const event = await this.createEvent(eventCode, season);
		await this.addMatchesToEvent(event);
		await this.addTeamsToEvent(event);
		await this.addAwardsToEvent(event);
		await this.getRankingsFromFtcApi(event);
		return event;
	}

}

export class DcsApi extends FtcScoutApi {
	baseUrl = "https://dcsrobotics.club:3000/";
	
	getEventMatchesData(eventCode, season = null) {
		season ??= this.seasonCode;
		return fetch(`${this.baseUrl}event/${season}/${eventCode}/matches`);
	}
	
	getEventData(eventCode, season = null) {
		season ??= this.seasonCode;
		return fetch(`${this.baseUrl}event/${season}/${eventCode}`);
	}
	
	getEventTeamsData(eventCode, season = null) {
		season ??= this.seasonCode;
		return fetch(`${this.baseUrl}event/${season}/${eventCode}/teams`);
	
	}
	
	getTeamData(teamCode) {
		return fetch(`${this.baseUrl}team/${teamCode}`);
	
	}

}

// const api = new FtcScoutApi();
// 
// const e = await api.createEvent("2025", "USMIKEQ");
// const matchData = await api.getEventMatchesData("2025", "USMIKEQ").then((results) => results.json());
// matchData.forEach((x) => {
// const m = new FtcMatch();
// // m.ftcEvent = e;
// Object.assign(m, x);
// e.matches.set(m.id, m); 
// })
// 
// e.matches.get(3)