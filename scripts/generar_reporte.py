import sys
import pandas as pd
from sqlalchemy import create_engine
from openpyxl import load_workbook

codigo = sys.argv[1]

engine = create_engine("mysql+pymysql://root:@localhost/laboratorio")

query = f"SELECT * FROM muestras_suelo WHERE CODIGO='{codigo}'"
df = pd.read_sql(query, engine)

if df.empty:
    print("No encontrado")
    exit()

fila = df.iloc[0]

archivo = load_workbook("plantillas/plantilla.xlsx")
hoja = archivo["Base_Datos"]

# rellenar plantilla
hoja["A3"] = fila["CODIGO"]
hoja["B3"] = fila["LABORATORIO"]
hoja["D3"] = str(fila["FECHA_DE_MUESTREO"])
hoja["F3"] = fila["NOMBRES_Y_APELLIDOS"]
hoja["G3"] = fila["DNI"]
hoja["H3"] = fila["DEP"]

ruta = f"reportes/reporte_{codigo}.xlsx"
archivo.save(ruta)

print("Reporte generado")