import 'package:scaffolding_sale/backend/cloud_store.dart';
import '../models/transporter_models.dart';

class TransporterService {
  static const _kTransportersKey = 'transporters_data';

  // Helper method to get the list from storage
  Future<List<Transporter>> getTransporters() async {
    final transporters = await CloudStore.readJson<List<Transporter>>(
      _kTransportersKey,
      (json) => (json as List<dynamic>)
          .map((item) => Transporter.fromJson(item as Map<String, dynamic>))
          .toList(),
    );
    return transporters ?? [];
  }

  // Helper method to save the list to storage
  Future<void> _saveTransporters(List<Transporter> transporters) async {
    final encoded = transporters.map((transporter) => transporter.toJson()).toList();
    await CloudStore.writeJson(_kTransportersKey, encoded);
  }

  Future<void> addTransporter(Transporter transporter) async {
    final transporters = await getTransporters();
    transporters.add(transporter);
    await _saveTransporters(transporters);
  }

  Future<void> addVehicleToTransporter(
      String transporterId, Vehicle vehicle) async {
    final transporters = await getTransporters();
    final transporterIndex =
        transporters.indexWhere((t) => t.id == transporterId);
    if (transporterIndex != -1) {
      transporters[transporterIndex].vehicles.add(vehicle);
      await _saveTransporters(transporters);
    }
  }

  Future<void> addDriverToTransporter(
      String transporterId, Driver driver) async {
    final transporters = await getTransporters();
    final transporterIndex =
        transporters.indexWhere((t) => t.id == transporterId);
    if (transporterIndex != -1) {
      transporters[transporterIndex].drivers.add(driver);
      await _saveTransporters(transporters);
    }
  }
}
