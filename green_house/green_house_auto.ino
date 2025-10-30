/*
 * =======================================================================================
 * GREEN HOUSE AUTOMATIC CONTROL SYSTEM - ARDUINO UNO (ATmega328P)
 * =======================================================================================
 *
 * Konfigurasi:
 * - Sensor: DHT22 (default) atau DHT11 via #define USE_DHT11
 * - LCD: 16x2 I2C (alamat 0x27, SDA=A4, SCL=A5)
 * - Relay: 3 channel (aktif LOW)
 *   - Kipas 1: D3
 *   - Kipas 2: D4
 *   - Pompa:  D5
 * - WiFi: ESP-01 (SoftwareSerial D10=TX, D11=RX, 9600 baud)
 * - Serial USB: 115200 baud (logging CSV)
 *
 * Ambang Kontrol:
 * - Kipas ON jika suhu > 30.0°C
 * - Pompa ON jika kelembapan < 60.0%
 *
 * Endpoint: http://192.168.1.10/green_house/input.php
 *
 * =======================================================================================
 */

// ---------------------------------------------------------------------------------------
// KONFIGURASI & AMBANG
// ---------------------------------------------------------------------------------------
#define USE_DHT11             0     // 0 = DHT22, 1 = DHT11
#define LCD_I2C_ADDR         0x27   // Alamat I2C LCD (coba 0x3F jika tidak tampil)
#define DHT_PIN               2     // Pin data DHT
#define RELAY_FAN1            3
#define RELAY_FAN2            4
#define RELAY_PUMP            5
#define ESP_TX                10    // SoftwareSerial TX ke ESP-01 RX
#define ESP_RX                11    // SoftwareSerial RX dari ESP-01 TX

#define FAN_ON_TEMP_C        30.0   // Ambang suhu kipas ON (°C)
#define PUMP_ON_HUMID_PCT    60.0   // Ambang kelembapan pompa ON (%)
#define SENSOR_READ_INTERVAL  2000  // Interval baca sensor (ms)
#define LCD_REFRESH_INTERVAL  1000  // Interval refresh LCD (ms)
#define WIFI_SEND_INTERVAL   10000  // Interval kirim data WiFi (ms)
#define WIFI_PING_INTERVAL   30000  // Interval ping watchdog ESP (ms)
#define COMMAND_POLL_INTERVAL 5000  // Interval polling command manual (ms)

// Perintah AT timeout
#define AT_TIMEOUT_SHORT      2000
#define AT_TIMEOUT_LONG       5000
#define AT_TIMEOUT_CONNECT   10000

// Fail-safe sensor
#define SENSOR_MAX_FAIL       5     // Maks gagal berturut-turut sebelum error

// Konfigurasi WiFi
const char* WIFI_SSID = "YourSSID";
const char* WIFI_PASS = "YourPassword";
const char* WIFI_HOST = "192.168.1.10";

// ---------------------------------------------------------------------------------------
// INCLUDES & DEFINE
// ---------------------------------------------------------------------------------------
#if USE_DHT11
  #include <DHT.h>
  #define DHT_TYPE DHT11
#else
  #include <DHT.h>
  #define DHT_TYPE DHT22
#endif

#include <Wire.h>
#include <LiquidCrystal_I2C.h>
#include <SoftwareSerial.h>

// ---------------------------------------------------------------------------------------
// OBJEK GLOBAL
// ---------------------------------------------------------------------------------------
DHT dht(DHT_PIN, DHT_TYPE);
LiquidCrystal_I2C lcd(LCD_I2C_ADDR, 16, 2);
SoftwareSerial espSerial(ESP_RX, ESP_TX);  // RX, TX

// ---------------------------------------------------------------------------------------
// VARIABEL STATUS
// ---------------------------------------------------------------------------------------
struct DHTData {
  float temp;
  float humid;
  bool ok;
};

float lastTemp = 0.0;
float lastHumid = 0.0;
int sensorFailCount = 0;
bool sensorError = false;

bool fan1State = false;
bool fan2State = false;
bool pumpState = false;

// State machine WiFi
enum WiFiState {
  WIFI_IDLE,
  WIFI_RESET,
  WIFI_INIT,
  WIFI_JOIN,
  WIFI_CONNECTING,
  WIFI_SENDING
};
WiFiState wifiState = WIFI_IDLE;
bool wifiConnected = false;
unsigned long wifiRetryDelay = 1000;  // Backoff eksponensial
unsigned long lastWifiAttempt = 0;

// Timing non-blocking
unsigned long lastSensorRead = 0;
unsigned long lastLcdRefresh = 0;
unsigned long lastWifiSend = 0;
unsigned long lastWifiPing = 0;
unsigned long lastCommandPoll = 0;

// Buffer untuk response AT (hindari String dinamis)
char espBuffer[256];

// ---------------------------------------------------------------------------------------
// SETUP
// ---------------------------------------------------------------------------------------
void setup() {
  // Serial USB untuk logging
  Serial.begin(115200);
  delay(500);

  Serial.println(F("========================================"));
  Serial.println(F("Green House Control System v1.0"));
  Serial.println(F("========================================"));

  // Inisialisasi komponen
  initRelays();
  initLCD();
  initSensor();
  initESP();

  Serial.println(F("Setup complete. Starting main loop..."));
  Serial.println(F("CSV: millis,temp_c,humid_pct,fan1,fan2,pump"));
}

// ---------------------------------------------------------------------------------------
// LOOP UTAMA (NON-BLOCKING)
// ---------------------------------------------------------------------------------------
void loop() {
  unsigned long now = millis();

  // 1. Baca sensor
  if (now - lastSensorRead >= SENSOR_READ_INTERVAL) {
    lastSensorRead = now;
    readAndControlSensor();
  }

  // 2. Refresh LCD
  if (now - lastLcdRefresh >= LCD_REFRESH_INTERVAL) {
    lastLcdRefresh = now;
    updateLCD();
  }

  // 3. State machine WiFi
  handleWiFiState();

  // 4. Kirim data WiFi (jika terkoneksi)
  if (wifiConnected && (now - lastWifiSend >= WIFI_SEND_INTERVAL)) {
    lastWifiSend = now;
    sendDataToServer();
  }

  // 5. Ping watchdog ESP
  if (wifiConnected && (now - lastWifiPing >= WIFI_PING_INTERVAL)) {
    lastWifiPing = now;
    pingESP();
  }

  // 6. Poll command manual dari web (jika terkoneksi)
  if (wifiConnected && (now - lastCommandPoll >= COMMAND_POLL_INTERVAL)) {
    lastCommandPoll = now;
    pollAndExecuteCommand();
  }
}

// ---------------------------------------------------------------------------------------
// INISIALISASI KOMPONEN
// ---------------------------------------------------------------------------------------

void initRelays() {
  // Relay aktif LOW: LOW = ON, HIGH = OFF
  pinMode(RELAY_FAN1, OUTPUT);
  pinMode(RELAY_FAN2, OUTPUT);
  pinMode(RELAY_PUMP, OUTPUT);

  // Safety: semua relay OFF (HIGH) saat boot
  digitalWrite(RELAY_FAN1, HIGH);
  digitalWrite(RELAY_FAN2, HIGH);
  digitalWrite(RELAY_PUMP, HIGH);

  Serial.println(F("Relays initialized (OFF)"));
}

void initLCD() {
  lcd.init();
  lcd.backlight();
  lcd.setCursor(0, 0);
  lcd.print(F("Green House"));
  lcd.setCursor(0, 1);
  lcd.print(F("Initializing..."));
  delay(1500);
  lcd.clear();
  Serial.println(F("LCD initialized"));
}

void initSensor() {
  dht.begin();
  Serial.println(F("DHT sensor initialized"));
}

void initESP() {
  espSerial.begin(9600);
  delay(500);
  Serial.println(F("ESP-01 SoftwareSerial initialized"));

  // Mulai state machine WiFi
  wifiState = WIFI_RESET;
  lastWifiAttempt = millis();
}

// ---------------------------------------------------------------------------------------
// KONTROL RELAY & AKTUATOR
// ---------------------------------------------------------------------------------------

void activeLowWrite(uint8_t pin, bool on) {
  // Relay aktif LOW: on=true -> LOW, on=false -> HIGH
  digitalWrite(pin, on ? LOW : HIGH);
}

void setFans(bool on) {
  fan1State = on;
  fan2State = on;
  activeLowWrite(RELAY_FAN1, on);
  activeLowWrite(RELAY_FAN2, on);
}

void setPump(bool on) {
  pumpState = on;
  activeLowWrite(RELAY_PUMP, on);
}

void allRelaysOff() {
  setFans(false);
  setPump(false);
  Serial.println(F("ALERT: All relays OFF (fail-safe)"));
}

// ---------------------------------------------------------------------------------------
// SENSOR DHT (FAIL-SAFE)
// ---------------------------------------------------------------------------------------

DHTData readDhtSafe() {
  DHTData data;
  float t = dht.readTemperature();
  float h = dht.readHumidity();

  if (isnan(t) || isnan(h)) {
    data.ok = false;
    data.temp = lastTemp;
    data.humid = lastHumid;
    return data;
  }

  data.temp = t;
  data.humid = h;
  data.ok = true;
  return data;
}

void readAndControlSensor() {
  DHTData data = readDhtSafe();

  if (!data.ok) {
    sensorFailCount++;
    Serial.println(F("DHT read failed"));

    // Fail-safe setelah 5 kali gagal
    if (sensorFailCount >= SENSOR_MAX_FAIL) {
      sensorError = true;
      allRelaysOff();
      Serial.println(F("ALERT: Sensor error - fail-safe activated"));
    }
    return;
  }

  // Reset fail count jika berhasil
  sensorFailCount = 0;
  sensorError = false;

  // Update nilai valid
  lastTemp = data.temp;
  lastHumid = data.humid;

  // Kontrol kipas (suhu > 30°C)
  bool fansOn = (data.temp > FAN_ON_TEMP_C);
  setFans(fansOn);

  // Kontrol pompa (kelembapan < 60%)
  bool pumpOn = (data.humid < PUMP_ON_HUMID_PCT);
  setPump(pumpOn);

  // Log CSV
  Serial.print(millis());
  Serial.print(F(","));
  Serial.print(data.temp);
  Serial.print(F(","));
  Serial.print(data.humid);
  Serial.print(F(","));
  Serial.print(fan1State ? 1 : 0);
  Serial.print(F(","));
  Serial.print(fan2State ? 1 : 0);
  Serial.print(F(","));
  Serial.println(pumpState ? 1 : 0);
}

// ---------------------------------------------------------------------------------------
// LCD DISPLAY
// ---------------------------------------------------------------------------------------

void updateLCD() {
  if (sensorError) {
    lcd.setCursor(0, 0);
    lcd.print(F("SENSOR ERR    "));
    lcd.setCursor(0, 1);
    lcd.print(F("Check DHT!    "));
    return;
  }

  // Baris 0: S:xx.xC H:yy.y%
  lcd.setCursor(0, 0);
  char line0[17];
  snprintf(line0, 17, "S:%5.1fC H:%5.1f%%", lastTemp, lastHumid);
  lcd.print(line0);

  // Baris 1: F1:O F2:O P:O
  lcd.setCursor(0, 1);
  char line1[17];
  snprintf(line1, 17, "F1:%c F2:%c P:%c",
    fan1State ? 'O' : 'F',
    fan2State ? 'O' : 'F',
    pumpState ? 'O' : 'F'
  );
  lcd.print(line1);
}

// ---------------------------------------------------------------------------------------
// ESP-01 WIFI (AT COMMANDS - NON-BLOCKING)
// ---------------------------------------------------------------------------------------

void handleWiFiState() {
  unsigned long now = millis();

  switch (wifiState) {
    case WIFI_IDLE:
      break;

    case WIFI_RESET:
      if (now - lastWifiAttempt >= wifiRetryDelay) {
        Serial.println(F("WiFi: Resetting ESP..."));
        espReset();
        wifiState = WIFI_INIT;
        lastWifiAttempt = now;
      }
      break;

    case WIFI_INIT:
      if (espSendAT("AT", AT_TIMEOUT_SHORT, "OK")) {
        Serial.println(F("WiFi: ESP OK"));
        if (espSendAT("AT+CIPMUX=0", AT_TIMEOUT_SHORT, "OK")) {
          Serial.println(F("WiFi: Single connection"));
          wifiState = WIFI_JOIN;
        } else {
          wifiState = WIFI_RESET;
          wifiRetryDelay *= 2;
          if (wifiRetryDelay > 30000) wifiRetryDelay = 30000;
        }
      }
      break;

    case WIFI_JOIN:
      if (now - lastWifiAttempt >= wifiRetryDelay) {
        Serial.println(F("WiFi: Joining network..."));
        if (espJoinWifi()) {
          Serial.println(F("WiFi: Connected!"));
          wifiConnected = true;
          wifiState = WIFI_IDLE;
          wifiRetryDelay = 1000;
        } else {
          Serial.println(F("WiFi: Join failed"));
          wifiState = WIFI_RESET;
          wifiRetryDelay *= 2;
          if (wifiRetryDelay > 30000) wifiRetryDelay = 30000;
        }
        lastWifiAttempt = now;
      }
      break;

    default:
      wifiState = WIFI_IDLE;
      break;
  }
}

void espReset() {
  espSendAT("AT+RST", AT_TIMEOUT_LONG, "OK");
  delay(500);
  // Tunggu ESP siap
  unsigned long start = millis();
  while (millis() - start < 3000) {
    if (espSerial.available()) {
      espSerial.read();
    }
  }
}

bool espInit() {
  if (!espSendAT("AT", AT_TIMEOUT_SHORT, "OK")) return false;
  if (!espSendAT("AT+CIPMUX=0", AT_TIMEOUT_SHORT, "OK")) return false;
  return true;
}

bool espJoinWifi() {
  String cmd;
  cmd.reserve(64);
  cmd = "AT+CWJAP=\"" + String(WIFI_SSID) + "\",\"" + String(WIFI_PASS) + "\"";
  return espSendAT(cmd, AT_TIMEOUT_LONG * 2, "OK");
}

bool espSendAT(const String& cmd, uint16_t timeoutMs, const char* expect, bool echo) {
  if (echo) {
    Serial.print(F("AT> "));
    Serial.println(cmd);
  }

  espSerial.println(cmd);
  espSerial.flush();

  unsigned long start = millis();
  size_t bufIdx = 0;
  espBuffer[0] = '\0';

  while (millis() - start < timeoutMs) {
    if (espSerial.available()) {
      char c = espSerial.read();
      if (c >= 32 && c <= 126 && bufIdx < 255) {
        espBuffer[bufIdx++] = c;
        espBuffer[bufIdx] = '\0';
      }

      // Cek apakah ada expect string
      if (strstr(espBuffer, expect) != NULL) {
        if (echo) {
          Serial.print(F("AT< "));
          Serial.println(espBuffer);
        }
        return true;
      }
    }
  }

  if (echo && bufIdx > 0) {
    Serial.print(F("AT< "));
    Serial.println(espBuffer);
  }
  return false;
}

void espHttpGet(const String& url) {
  if (!wifiConnected) return;

  // Ekstrak path dari URL
  String path;
  path.reserve(256);
  int idx = url.indexOf('/', 10);  // Cari setelah "http://"
  if (idx > 0) {
    path = url.substring(idx);
  } else {
    path = "/";
  }

  Serial.print(F("WiFi: Sending GET "));
  Serial.println(path);

  // Connect
  String cmd;
  cmd.reserve(64);
  cmd = "AT+CIPSTART=\"TCP\",\"" + String(WIFI_HOST) + "\",80";
  if (!espSendAT(cmd, AT_TIMEOUT_CONNECT, "OK")) {
    Serial.println(F("WiFi: Connect failed"));
    wifiConnected = false;
    wifiState = WIFI_RESET;
    return;
  }

  delay(100);

  // Kirim request HTTP
  String httpReq;
  httpReq.reserve(512);
  httpReq = "GET " + path + " HTTP/1.1\r\n";
  httpReq += "Host: " + String(WIFI_HOST) + "\r\n";
  httpReq += "Connection: close\r\n\r\n";

  cmd = "AT+CIPSEND=" + String(httpReq.length());
  espSerial.println(cmd);
  delay(50);

  // Cek ">"
  unsigned long start = millis();
  bool gotPrompt = false;
  while (millis() - start < 1000) {
    if (espSerial.available()) {
      char c = espSerial.read();
      if (c == '>') {
        gotPrompt = true;
        break;
      }
    }
  }

  if (!gotPrompt) {
    Serial.println(F("WiFi: No prompt"));
    espSendAT("AT+CIPCLOSE", AT_TIMEOUT_SHORT, "OK");
    return;
  }

  // Kirim data
  espSerial.print(httpReq);
  espSerial.flush();

  delay(100);

  // Baca response (opsional)
  while (espSerial.available()) {
    espSerial.read();
  }

  // Close
  espSendAT("AT+CIPCLOSE", AT_TIMEOUT_SHORT, "OK");
  Serial.println(F("WiFi: Request sent"));
}

void sendDataToServer() {
  String url;
  url.reserve(256);
  url = "http://" + String(WIFI_HOST) + "/green_house/input.php?suhu=";
  url += String(lastTemp, 1);
  url += "&lembab=" + String(lastHumid, 1);
  url += "&fan1=" + String(fan1State ? 1 : 0);
  url += "&fan2=" + String(fan2State ? 1 : 0);
  url += "&pompa=" + String(pumpState ? 1 : 0);

  espHttpGet(url);
}

void pingESP() {
  if (espSendAT("AT", AT_TIMEOUT_SHORT, "OK")) {
    // ESP hidup
  } else {
    Serial.println(F("WiFi: Ping failed"));
    wifiConnected = false;
    wifiState = WIFI_RESET;
  }
}

// ---------------------------------------------------------------------------------------
// POLLING & EKSEKUSI COMMAND MANUAL DARI WEB
// ---------------------------------------------------------------------------------------

void pollAndExecuteCommand() {
  // GET request ke get_command.php
  String url;
  url.reserve(256);
  url = "http://" + String(WIFI_HOST) + "/green_house/get_command.php";

  espSerial.flush();

  // Connect ke server
  String cmd;
  cmd.reserve(64);
  cmd = "AT+CIPSTART=\"TCP\",\"" + String(WIFI_HOST) + "\",80";
  if (!espSendAT(cmd, AT_TIMEOUT_CONNECT, "OK")) {
    Serial.println(F("Command: Connect failed"));
    return;
  }

  delay(100);

  // Kirim GET request
  String httpReq;
  httpReq.reserve(256);
  httpReq = "GET " + url.substring(url.indexOf('/', 10)) + " HTTP/1.1\r\n";
  httpReq += "Host: " + String(WIFI_HOST) + "\r\n";
  httpReq += "Connection: close\r\n\r\n";

  cmd = "AT+CIPSEND=" + String(httpReq.length());
  espSerial.println(cmd);
  delay(50);

  // Wait for prompt
  unsigned long start = millis();
  bool gotPrompt = false;
  while (millis() - start < 1000) {
    if (espSerial.available()) {
      char c = espSerial.read();
      if (c == '>') {
        gotPrompt = true;
        break;
      }
    }
  }

  if (!gotPrompt) {
    Serial.println(F("Command: No prompt"));
    espSendAT("AT+CIPCLOSE", AT_TIMEOUT_SHORT, "OK");
    return;
  }

  // Send request
  espSerial.print(httpReq);
  espSerial.flush();
  delay(200);

  // Parse response JSON
  String response = "";
  start = millis();
  while (millis() - start < AT_TIMEOUT_SHORT) {
    if (espSerial.available()) {
      char c = espSerial.read();
      if (c >= 32 && c <= 126) {
        response += c;
      }
    }
  }

  // Close connection
  espSendAT("AT+CIPCLOSE", AT_TIMEOUT_SHORT, "OK");

  // Parse JSON sederhana
  int cmdId = parseCommandJson(response);

  if (cmdId > 0) {
    // Update ke server bahwa command sudah dieksekusi
    markCommandExecuted(cmdId);
  }
}

int parseCommandJson(const String& json) {
  // Parse JSON manual: {"ok":true,"command":{"id":123,"fan1":1,"fan2":0,"pompa":0}}
  // atau {"ok":true,"command":null}

  if (json.indexOf("\"command\":null") > 0) {
    // Tidak ada command
    return 0;
  }

  // Ekstrak ID
  int idStart = json.indexOf("\"id\":");
  if (idStart < 0) return 0;

  idStart += 5; // len("\"id\":")
  int idEnd = json.indexOf(',', idStart);
  if (idEnd < 0) {
    idEnd = json.indexOf('}', idStart);
    if (idEnd < 0) return 0;
  }

  String idStr = json.substring(idStart, idEnd);
  int cmdId = idStr.toInt();

  // Ekstrak fan1
  int fan1Start = json.indexOf("\"fan1\":");
  if (fan1Start > 0) {
    fan1Start += 7;
    int fan1End = json.indexOf(',', fan1Start);
    if (fan1End < 0) fan1End = json.indexOf('}', fan1Start);
    String fan1Str = json.substring(fan1Start, fan1End);
    bool fan1 = (fan1Str.toInt() == 1);
    activeLowWrite(RELAY_FAN1, fan1);
    fan1State = fan1;
  }

  // Ekstrak fan2
  int fan2Start = json.indexOf("\"fan2\":");
  if (fan2Start > 0) {
    fan2Start += 7;
    int fan2End = json.indexOf(',', fan2Start);
    if (fan2End < 0) fan2End = json.indexOf('}', fan2Start);
    String fan2Str = json.substring(fan2Start, fan2End);
    bool fan2 = (fan2Str.toInt() == 1);
    activeLowWrite(RELAY_FAN2, fan2);
    fan2State = fan2;
  }

  // Ekstrak pompa
  int pompaStart = json.indexOf("\"pompa\":");
  if (pompaStart > 0) {
    pompaStart += 8;
    int pompaEnd = json.indexOf('}', pompaStart);
    String pompaStr = json.substring(pompaStart, pompaEnd);
    bool pompa = (pompaStr.toInt() == 1);
    activeLowWrite(RELAY_PUMP, pompa);
    pumpState = pompa;
  }

  Serial.print(F("Command executed: ID="));
  Serial.println(cmdId);

  return cmdId;
}

void markCommandExecuted(int cmdId) {
  String url;
  url.reserve(256);
  url = "http://" + String(WIFI_HOST) + "/green_house/update_command.php?id=" + String(cmdId);

  espHttpGet(url);
  Serial.print(F("Command marked executed: ID="));
  Serial.println(cmdId);
}

// ---------------------------------------------------------------------------------------
// CHECKLIST WIRING (dokumentasi)
// ---------------------------------------------------------------------------------------
/*
 * WIRING CHECKLIST:
 * =================
 *
 * Power Supply:
 * - UNO 5V → VCC LCD I2C, VCC DHT (jika 5V), VCC relay module
 * - CATATAN: ESP-01 harus memakai regulator 3.3V terpisah (≥300mA)!
 * - UNO GND → GND semua modul (LCD, DHT, relay, ESP-01)
 *
 * Sensor DHT:
 * - D2 → Data DHT (+ resistor pull-up 10k ke VCC jika diperlukan)
 * - VCC → 5V/3V3 sesuai DHT (kebanyakan 3.3V tolerant)
 *
 * LCD I2C (16x2):
 * - A4 (SDA) → SDA LCD
 * - A5 (SCL) → SCL LCD
 * - VCC → 5V UNO
 * - GND → GND UNO
 * - Default address: 0x27 (jika tidak tampil, coba 0x3F)
 *
 * Relay Module (3 channel):
 * - D3 → IN1 (Kipas 1)
 * - D4 → IN2 (Kipas 2)
 * - D5 → IN3 (Pompa)
 * - VCC → 5V UNO
 * - GND → GND UNO
 * - COM → NEGATIF kipas/pompa
 * - NO → POSITIF kipas/pompa (via power supply eksternal)
 *
 * ESP-01 (SoftwareSerial):
 * - D10 (TX) → RX ESP-01 (perlu level shifter/resistor divider untuk 3.3V!)
 * - D11 (RX) ← TX ESP-01 (langsung 3.3V OK)
 * - 3.3V ESP-01 → regulator 3.3V eksternal (≥300mA)
 * - GND ESP-01 → GND UNO
 *
 * Aktuator (via relay):
 * - Kipas 1/2: DC 5V (atau sesuai spesifikasi)
 * - Pompa: DC 5V/12V (sesuai kebutuhan)
 * - Power supply eksternal memadai (relay sebagai saklar)
 *
 * CATATAN PENTING:
 * - Jangan ambil arus besar dari pin 5V UNO!
 * - ESP-01 harus 3.3V stabil (≥300mA)
 * - Relay aktif LOW: LOW = ON, HIGH = OFF
 * - Gunakan level shifter untuk TX ke ESP-01 atau resistor divider (10k + 20k)
 *
 * Troubleshooting:
 * - LCD blank: cek I2C address (0x27 atau 0x3F)
 * - DHT NaN: cek kabel, resistor pull-up, power supply
 * - ESP tidak connect: cek power 3.3V, kabel, SSID/password
 * - Relay tidak berfungsi: cek relay aktif LOW/HIGH sesuai hardware
 */

