/**
 * ThinkFix Word Master Dictionary
 * Multi-domain vocabulary collection for educational and trivia gameplay.
 */
const wordList = [
    // Computer Science & Programming
    { word: "python", hint: "High-level programming language known for readability & AI", category: "💻 Programming" },
    { word: "golang", hint: "Fast compiled language developed by Google engineers", category: "💻 Programming" },
    { word: "binary", hint: "Base-2 number system consisting of 0s and 1s", category: "💻 Programming" },
    { word: "coding", hint: "Writing instructions for computer execution", category: "💻 Programming" },
    { word: "syntax", hint: "Rules governing the structure of programming statements", category: "💻 Programming" },
    { word: "buffer", hint: "Temporary holding area in RAM for data streaming", category: "💻 Programming" },
    { word: "cursor", hint: "Movable indicator on a computer screen", category: "💻 Programming" },
    { word: "thread", hint: "Lightweight sub-process sharing address space", category: "⚙️ Systems" },
    { word: "kernel", hint: "Core central component of an operating system", category: "⚙️ Systems" },
    { word: "socket", hint: "Endpoint for sending and receiving network data", category: "🌐 Networking" },
    { word: "router", hint: "Networking device forwarding packets between networks", category: "🌐 Networking" },
    { word: "packet", hint: "Formatted unit of data transmitted over a network", category: "🌐 Networking" },
    { word: "switch", hint: "Hardware device connecting devices on a computer network", category: "🌐 Networking" },
    { word: "server", hint: "Computer system providing resources to client machines", category: "🌐 Networking" },
    { word: "client", hint: "Device or app that requests services from a server", category: "🌐 Networking" },
    
    // AI & Machine Learning
    { word: "vector", hint: "Quantity with magnitude and direction or embedding array", category: "🧠 AI & ML" },
    { word: "neural", hint: "Relating to biological brain cells or deep learning nodes", category: "🧠 AI & ML" },
    { word: "tensor", hint: "Multi-dimensional mathematical array used in deep learning", category: "🧠 AI & ML" },
    { word: "prompt", hint: "Natural language input query given to an LLM", category: "🧠 AI & ML" },
    { word: "neuron", hint: "Fundamental unit of the brain and nervous system", category: "🧠 AI & ML" },
    { word: "matrix", hint: "Rectangular array of numbers arranged in rows and columns", category: "🧠 AI & ML" },
    { word: "weight", hint: "Learnable parameter in artificial neural network layers", category: "🧠 AI & ML" },
    { word: "epoch", hint: "One complete pass through the entire training dataset", category: "🧠 AI & ML" },

    // Database Systems
    { word: "schema", hint: "Logical blueprint or skeleton structure of a database", category: "🗄️ Database" },
    { word: "record", hint: "Single complete row entry inside a database table", category: "🗄️ Database" },
    { word: "commit", hint: "SQL command making database transaction changes permanent", category: "🗄️ Database" },
    { word: "oracle", hint: "Famous enterprise relational database management software", category: "🗄️ Database" },
    { word: "sqlite", hint: "Lightweight serverless self-contained SQL database engine", category: "🗄️ Database" },
    { word: "column", hint: "Vertical arrangement of data items in a database table", category: "🗄️ Database" },
    { word: "backup", hint: "Copy of computer data taken and stored elsewhere", category: "🗄️ Database" },

    // Cybersecurity
    { word: "cipher", hint: "Algorithm used for performing encryption or decryption", category: "🛡️ Security" },
    { word: "crypto", hint: "Related to secret writing, encryption and secure keys", category: "🛡️ Security" },
    { word: "hacker", hint: "Person using computer skills to overcome technical problems or gain access", category: "🛡️ Security" },
    { word: "attack", hint: "Malicious attempt to destroy, expose, or steal digital data", category: "🛡️ Security" },
    { word: "trojan", hint: "Malware disguised as legitimate useful software", category: "🛡️ Security" },
    { word: "phish", hint: "Fraudulent attempt to steal sensitive passwords via deceptive emails", category: "🛡️ Security" },
    { word: "cookie", hint: "Small piece of data stored on user browser by websites", category: "🛡️ Security" },

    // Science & Mathematics
    { word: "atomic", hint: "Relating to atoms or indivisible execution unit", category: "🔬 Science" },
    { word: "proton", hint: "Stable subatomic particle with positive electric charge", category: "🔬 Science" },
    { word: "carbon", hint: "Non-metallic chemical element with atomic number 6", category: "🔬 Science" },
    { word: "galaxy", hint: "Gravitationally bound system of stars, stellar remnants and gas", category: "🌌 Astronomy" },
    { word: "planet", hint: "Celestial body moving in an elliptical orbit around a star", category: "🌌 Astronomy" },
    { word: "radius", hint: "Straight line from the center to circumference of a circle", category: "📐 Mathematics" },
    { word: "factor", hint: "Number that divides into another number evenly without remainder", category: "📐 Mathematics" },
    { word: "lambda", hint: "Eleventh letter of Greek alphabet, symbol for wavelength or anonymous func", category: "📐 Mathematics" },
    { word: "plasma", hint: "Fourth fundamental state of matter with ionized gases", category: "🔬 Science" },
    { word: "oxygen", hint: "Colorless odorless reactive gas essential for life", category: "🔬 Science" },

    // Fun General Knowledge & Tech
    { word: "github", hint: "World's largest platform for hosting and sharing source code", category: "🌐 Tech & Web" },
    { word: "google", hint: "World's most popular Internet search engine company", category: "🌐 Tech & Web" },
    { word: "amazon", hint: "Massive online retail platform and cloud computing giant", category: "🌐 Tech & Web" },
    { word: "mobile", hint: "Portable electronic communication and computing device", category: "🌐 Tech & Web" },
    { word: "camera", hint: "Optical instrument used to capture images or video", category: "🎯 General" },
    { word: "guitar", hint: "Fretted musical instrument typically with six strings", category: "🎵 Arts" },
    { word: "island", hint: "Piece of land completely surrounded by water", category: "🌍 Geography" },
    { word: "silver", hint: "Precious lustrous greyish-white metallic chemical element", category: "💎 Minerals" },
    { word: "hockey", hint: "Fast-paced outdoor or ice sport played with sticks and puck/ball", category: "⚽ Sports" },
    { word: "knight", hint: "Chess piece moving in an L-shaped path", category: "♟️ Strategy" },
    { word: "castle", hint: "Fortified medieval stone structure or chess rook maneuver", category: "♟️ Strategy" },
    { word: "puzzle", hint: "Game, problem, or toy testing mental ingenuity or knowledge", category: "🎮 Gaming" }
];