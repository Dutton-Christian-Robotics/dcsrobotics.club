require("dotenv").config();
const express = require("express");
const cors = require("cors");
const db = require("./firebase.config").db;

const app = express();
app.use(cors());
const port = 3000;

const ftcScoutApiUrl = "https://api.ftcscout.org/rest/v1";

// app.get("/foo", async (req, res) => {
	// try {
	// 	const ref = db.ref("/foo"); // Replace this with your actual data path
	// 	const snapshot = await ref.once("value"); // Fetch data once
	// 	const data = snapshot.val();
	// 	console.log("Fetched data:", data); // Log to console
	// 	res.status(200).send(data); // Optional response to client
	// } catch (error) {
	// 	console.error("Error fetching data:", error);
	// 	res.status(500).send("Error fetching data");
	// }
// });

// app.get("/transfer/event/:season/:eventCode", async (req, res) => {
	// const { season, eventCode } = req.params;
	// try {
	// 	const result = await fetch(`${ftcScoutApiUrl}/events/${season}/${eventCode}`);
	// 	// console.log(`${ftcScoutApiUrl}/events/${season}/${eventCode}`);
	// 	const json = await result.json();
	// 	
	// 	const ref = db.ref(`/events/${season}/${eventCode}`);
	// 	ref.set(json);
	// 	res.status(200).send("OK");
// 
// 
	// } catch (error) {
	// 	console.error("Error fetching data:", error);
	// 	res.status(500).send("Error fetching data");		
	// }
// });
// 
// app.get("/transfer/teams/:season/:eventCode", async (req, res) => {
	// const { season, eventCode } = req.params;
	// try {
	// 	const result = await fetch(`${ftcScoutApiUrl}/events/${season}/${eventCode}/teams`);
	// 	// console.log(`${ftcScoutApiUrl}/events/${season}/${eventCode}`);
	// 	const json = await result.json();
	// 	
	// 	const ref = db.ref(`/events/${season}/${eventCode}/teams`);
	// 	ref.set(json);
	// 	res.status(200).send("OK");
// 
// 
	// } catch (error) {
	// 	console.error("Error fetching data:", error);
	// 	res.status(500).send("Error fetching data");		
	// }
// });
// 
// app.get("/transfer/matches/:season/:eventCode", async (req, res) => {
	// const { season, eventCode } = req.params;
	// try {
	// 	const result = await fetch(`${ftcScoutApiUrl}/events/${season}/${eventCode}/matches`);
	// 	// console.log(`${ftcScoutApiUrl}/events/${season}/${eventCode}`);
	// 	const json = await result.json();
	// 	
	// 	const ref = db.ref(`/events/${season}/${eventCode}/matches`);
	// 	ref.set(json);
	// 	res.status(200).send("OK");
// 
// 
	// } catch (error) {
	// 	console.error("Error fetching data:", error);
	// 	res.status(500).send("Error fetching data");		
	// }
// });
// 
// app.get("/transfer/awards/:season/:eventCode", async (req, res) => {
	// const { season, eventCode } = req.params;
	// try {
	// 	const result = await fetch(`${ftcScoutApiUrl}/events/${season}/${eventCode}/awards`);
	// 	// console.log(`${ftcScoutApiUrl}/events/${season}/${eventCode}`);
	// 	const json = await result.json();
	// 	
	// 	const ref = db.ref(`/events/${season}/${eventCode}/awards`);
	// 	ref.set(json);
	// 	res.status(200).send("OK");
// 
// 
	// } catch (error) {
	// 	console.error("Error fetching data:", error);
	// 	res.status(500).send("Error fetching data");		
	// }
// });

app.get("/event/:season/:eventCode", async (req, res) => {
	const { season, eventCode } = req.params;

	try {
		const ref = db.ref(`/events/${season}/${eventCode}`); // Replace this with your actual data path
		const snapshot = await ref.once("value"); // Fetch data once
		const data = Object.fromEntries(
			Object
			.entries(
				snapshot.val()
			)
			.filter(([key, val]) => {
				return !['matches', 'teams', 'awards'].includes(key);
			})
		);
		console.log("Fetched data:", data); // Log to console
		
		res.status(200).send(data); // Optional response to client
	} catch (error) {
		console.error("Error fetching data:", error);
		res.status(500).send("Error fetching data");
	}
});

app.get("/event/:season/:eventCode/awards", async (req, res) => {
	const { season, eventCode } = req.params;

	try {
		const ref = db.ref(`/events/${season}/${eventCode}/awards`); // Replace this with your actual data path
		const snapshot = await ref.once("value"); // Fetch data once
		const data = snapshot.val();
		console.log("Fetched data:", data); // Log to console
		
		res.status(200).send(data); // Optional response to client
	} catch (error) {
		console.error("Error fetching data:", error);
		res.status(500).send("Error fetching data");
	}
});

app.get("/event/:season/:eventCode/teams", async (req, res) => {
	const { season, eventCode } = req.params;
	let snapshot, data;
	const forceRefreshFromFtcScoutApi = Object.hasOwn(req.query, 'refresh')
		&&
			(Number(req.query.refresh) == 1)
			|| (/^true$/i.test(req.query.refresh)
		);


	try {
		const dcsApiRef = db.ref(`/events/${season}/${eventCode}/teams`); // Replace this with your actual data path
		if (!forceRefreshFromFtcScoutApi) {
			snapshot = await dcsApiRef.once("value"); // Fetch data once
			data = snapshot.val();
		}
		// console.log("Fetched data:", data); // Log to console
		
		if ((data == null) || !!forceRefreshFromFtcScoutApi) {
			try {
				const result = await fetch(`${ftcScoutApiUrl}/events/${season}/${eventCode}/teams`);
				// console.log(`${ftcScoutApiUrl}/events/${season}/${eventCode}`);
				const json = await result.json();
				
				dcsApiRef.set(json);
				res.status(200).send(json);
			
			
			} catch (error) {
				console.error("Error fetching data:", error);
				res.status(500).send(`Error fetching fresh teams data: ${error}`);		
			}

		} else {
			res.status(200).send(data); // Optional response to client
		}
	} catch (error) {
		console.error("Error fetching data:", error);
		res.status(500).send(`Error fetching teams data: ${error}`);
	}
});

app.get("/event/:season/:eventCode/matches", async (req, res) => {
	const { season, eventCode } = req.params;

	try {
		const ref = db.ref(`/events/${season}/${eventCode}/matches`); // Replace this with your actual data path
		const snapshot = await ref.once("value"); // Fetch data once
		const data = snapshot.val();
		console.log("Fetched data:", data); // Log to console
		
		res.status(200).send(data); // Optional response to client
	} catch (error) {
		console.error("Error fetching data:", error);
		res.status(500).send("Error fetching data");
	}
});

app.get("/team/:teamNumber", async (req, res) => {
	const { teamNumber } = req.params;
	let snapshot, data;
	const forceRefreshFromFtcScoutApi = Object.hasOwn(req.query, 'refresh')
		&&
			(Number(req.query.refresh) == 1)
			|| (/^true$/i.test(req.query.refresh)
		);

	try {
		const dcsApiRef = db.ref(`/teams/${teamNumber}`); 
		if (!forceRefreshFromFtcScoutApi) {
			const snapshot = await dcsApiRef.once("value"); // Fetch data once
			const data = snapshot.val();
		}		
		if ((data == null) || !!forceRefreshFromFtcScoutApi) {
			try {
				const result = await fetch(`${ftcScoutApiUrl}/teams/${teamNumber}`);
				const json = await result.json();
				
				dcsApiRef.set(json);
				res.status(200).send(json);
			
			
			} catch (error) {
				console.error("Error fetching data:", error);
				res.status(500).send("Error fetching data");		
			}
		
		} else {
			res.status(200).send(data); // Optional response to client
		}

	} catch (error) {
		console.error("Error fetching data:", error);
		res.status(500).send("Error fetching data");
	}
});

app.listen(port, () => {
	console.log(`Example app listening on port ${port}`);
});
